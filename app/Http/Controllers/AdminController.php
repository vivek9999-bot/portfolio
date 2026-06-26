<?php
/* =====================================================
   FILE: app/Http/Controllers/AdminController.php
   NAYI FILE BANAO is naam se, poora content paste karo.
   ===================================================== */

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;
use App\Models\Service;
use App\Models\Experience;
use App\Models\ContactMessage;
use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // ═══════════════ AUTH ═══════════════

    public function loginForm()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Email ya password galat hai.');
        }

        session(['admin_logged_in' => true, 'admin_id' => $user->id]);

        return redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_logged_in', 'admin_id']);
        return redirect()->route('admin.login')->with('success', 'Logout ho gaye.');
    }


    // ═══════════════ DASHBOARD ═══════════════

    public function dashboard()
    {
        $counts = [
            'projects' => Project::count(),
            'skills'   => Skill::count(),
            'services' => Service::count(),
            'unread'   => ContactMessage::whereNull('read_at')->count(),
        ];

        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact('counts', 'recentMessages'));
    }


    // ═══════════════ PROJECTS ═══════════════

    public function projectsIndex()
    {
        $projects = Project::orderBy('sort_order')->orderByDesc('created_at')->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function projectsCreate()
    {
        return view('admin.projects.form');
    }

    public function projectsStore(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'tech_stack' => 'nullable|string',
            'live_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'thumbnail' => 'nullable|image|max:2048',
            'featured' => 'nullable|boolean',
        ]);

        $data['featured'] = $request->has('featured');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('projects', 'public');
        }

        Project::create($data);

        return redirect()->route('admin.projects')->with('success', 'Project add ho gaya!');
    }

    public function projectsEdit(Project $project)
    {
        return view('admin.projects.form', compact('project'));
    }

    public function projectsUpdate(Request $request, Project $project)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'tech_stack' => 'nullable|string',
            'live_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'thumbnail' => 'nullable|image|max:2048',
            'featured' => 'nullable|boolean',
        ]);

        $data['featured'] = $request->has('featured');

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('projects', 'public');
        }

        $project->update($data);

        return redirect()->route('admin.projects')->with('success', 'Project update ho gaya!');
    }

    public function projectsDestroy(Project $project)
    {
        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }
        $project->delete();

        return back()->with('success', 'Project delete ho gaya.');
    }


    // ═══════════════ SKILLS ═══════════════

    public function skillsIndex()
    {
        $skills = Skill::orderBy('category')->orderBy('sort_order')->get();
        return view('admin.skills.index', compact('skills'));
    }

    public function skillsCreate()
    {
        return view('admin.skills.form');
    }

    public function skillsStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:10',
            'category' => 'required|string',
            'proficiency' => 'required|integer|min:0|max:100',
        ]);

        Skill::create($data);

        return redirect()->route('admin.skills')->with('success', 'Skill add ho gayi!');
    }

    public function skillsEdit(Skill $skill)
    {
        return view('admin.skills.form', compact('skill'));
    }

    public function skillsUpdate(Request $request, Skill $skill)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:10',
            'category' => 'required|string',
            'proficiency' => 'required|integer|min:0|max:100',
        ]);

        $skill->update($data);

        return redirect()->route('admin.skills')->with('success', 'Skill update ho gayi!');
    }

    public function skillsDestroy(Skill $skill)
    {
        $skill->delete();
        return back()->with('success', 'Skill delete ho gayi.');
    }


    // ═══════════════ SERVICES ═══════════════

    public function servicesIndex()
    {
        $services = Service::orderBy('sort_order')->get();
        return view('admin.services.index', compact('services'));
    }

    public function servicesCreate()
    {
        return view('admin.services.form');
    }

    public function servicesStore(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:10',
            'description' => 'required|string',
            'price' => 'nullable|integer|min:0',
        ]);

        Service::create($data);

        return redirect()->route('admin.services')->with('success', 'Service add ho gayi!');
    }

    public function servicesEdit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function servicesUpdate(Request $request, Service $service)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:10',
            'description' => 'required|string',
            'price' => 'nullable|integer|min:0',
        ]);

        $service->update($data);

        return redirect()->route('admin.services')->with('success', 'Service update ho gayi!');
    }

    public function servicesDestroy(Service $service)
    {
        $service->delete();
        return back()->with('success', 'Service delete ho gayi.');
    }


    // ═══════════════ EXPERIENCE ═══════════════

    public function experienceIndex()
    {
        $experiences = Experience::orderByDesc('start_date')->get();
        return view('admin.experience.index', compact('experiences'));
    }

    public function experienceCreate()
    {
        return view('admin.experience.form');
    }

    public function experienceStore(Request $request)
    {
        $data = $request->validate([
            'position' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'description' => 'nullable|string',
        ]);

        Experience::create($data);

        return redirect()->route('admin.experience')->with('success', 'Experience add ho gaya!');
    }

    public function experienceEdit(Experience $experience)
    {
        return view('admin.experience.form', compact('experience'));
    }

    public function experienceUpdate(Request $request, Experience $experience)
    {
        $data = $request->validate([
            'position' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'description' => 'nullable|string',
        ]);

        $experience->update($data);

        return redirect()->route('admin.experience')->with('success', 'Experience update ho gaya!');
    }

    public function experienceDestroy(Experience $experience)
    {
        $experience->delete();
        return back()->with('success', 'Experience delete ho gaya.');
    }


    // ═══════════════ MESSAGES ═══════════════

    public function messagesIndex()
    {
        $messages = ContactMessage::latest()->paginate(10);
        return view('admin.messages', compact('messages'));
    }

    public function messageRead(ContactMessage $message)
    {
        $message->update(['read_at' => now()]);
        return back()->with('success', 'Message read mark ho gaya.');
    }

    public function messagesReadAll()
    {
        ContactMessage::whereNull('read_at')->update(['read_at' => now()]);
        return back()->with('success', 'Saare messages read mark ho gaye.');
    }

    public function messagesDestroy(ContactMessage $message)
    {
        $message->delete();
        return back()->with('success', 'Message delete ho gaya.');
    }


    // ═══════════════ SETTINGS ═══════════════

    public function settingsIndex()
    {
        $portfolio = Portfolio::first() ?? new Portfolio();
        return view('admin.settings', compact('portfolio'));
    }

    public function settingsUpdate(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'about' => 'nullable|string',
            'about_extra' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:30',
            'location' => 'nullable|string|max:255',
            'github' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'twitter' => 'nullable|url',
            'resume_url' => 'nullable|url',
            'years_experience' => 'nullable|integer|min:0',
            'projects_count' => 'nullable|integer|min:0',
            'clients_count' => 'nullable|integer|min:0',
            'avatar' => 'nullable|image|max:2048',
            'password' => 'nullable|confirmed|min:6',
        ]);

        $portfolio = Portfolio::first() ?? new Portfolio();

        if ($request->hasFile('avatar')) {
            if ($portfolio->avatar) {
                Storage::disk('public')->delete($portfolio->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatar', 'public');
        }

        unset($data['password'], $data['password_confirmation']);

        $portfolio->fill($data);
        $portfolio->save();

        if ($request->filled('password')) {
            $admin = User::find(session('admin_id'));
            if ($admin) {
                $admin->update(['password' => Hash::make($request->password)]);
            }
        }

        return back()->with('success', 'Settings save ho gayi!');
    }
}