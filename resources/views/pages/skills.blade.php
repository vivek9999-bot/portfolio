@extends('layouts.app')
@section('title', 'Skills')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/skill.css') }}">
@endpush

@section('content')

<div class="sk-wrap">

  <!-- ═══ PAGE HEADER ═══ -->
  <div class="sk-header">
    <div class="ey">✦ What I Know</div>
    <h1>My <span class="gold">Skills</span></h1>
  </div>

  <!-- ═══ SKILLS SECTION ═══ -->
  <div class="section">

    @if($skills->count())
      @php $categories = $skills->groupBy('category'); @endphp
      @foreach($categories as $category => $categorySkills)
      <div class="sk-group">
        <div class="sk-cat-title">
          <span class="sk-line"></span>{{ $category }}
        </div>
        <div class="sk-grid">
          @foreach($categorySkills as $skill)
          <div class="sk-card">
            <div class="sk-top">
              <div class="sk-left">
                @if($skill->icon)<span class="sk-ic">{{ $skill->icon }}</span>@endif
                <span class="sk-name">{{ $skill->name }}</span>
              </div>
              <span class="sk-pct">{{ $skill->proficiency }}%</span>
            </div>
            <div class="sk-bar-bg">
              <div class="sk-bar" data-width="{{ $skill->proficiency }}%"></div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
      @endforeach

    @else
      @php
      $skillGroups = [
        'Frontend' => [
          ['name'=>'HTML5',       'icon'=>'🌐','pct'=>85],
          ['name'=>'CSS3',        'icon'=>'🎨','pct'=>80],
          ['name'=>'Bootstrap 5', 'icon'=>'📐','pct'=>80],
          ['name'=>'JavaScript',  'icon'=>'📜','pct'=>65],
        ],
        'Backend' => [
          ['name'=>'PHP 8',       'icon'=>'🐘','pct'=>75],
          ['name'=>'Laravel',     'icon'=>'🚀','pct'=>70],
          ['name'=>'Python 3',    'icon'=>'🐍','pct'=>70],
          ['name'=>'Django',      'icon'=>'🌿','pct'=>65],
        ],
        'Database & Tools' => [
          ['name'=>'MySQL',        'icon'=>'🗄️','pct'=>75],
          ['name'=>'Git & GitHub', 'icon'=>'🌿','pct'=>70],
          ['name'=>'REST APIs',    'icon'=>'🔌','pct'=>65],
          ['name'=>'VS Code',      'icon'=>'💻','pct'=>90],
        ],
      ];
      @endphp
      @foreach($skillGroups as $cat => $skills)
      <div class="sk-group">
        <div class="sk-cat-title">
          <span class="sk-line"></span>{{ $cat }}
        </div>
        <div class="sk-grid">
          @foreach($skills as $skill)
          <div class="sk-card">
            <div class="sk-top">
              <div class="sk-left">
                <span class="sk-ic">{{ $skill['icon'] }}</span>
                <span class="sk-name">{{ $skill['name'] }}</span>
              </div>
              <span class="sk-pct">{{ $skill['pct'] }}%</span>
            </div>
            <div class="sk-bar-bg">
              <div class="sk-bar" data-width="{{ $skill['pct'] }}%"></div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
      @endforeach
    @endif

    <!-- Currently Learning -->
    <div class="learning-box">
      <div class="learning-title">📚 Currently Learning</div>
      <div class="learning-chips">
        @foreach(['Vue.js','React','Docker','Linux/Ubuntu','AWS Basics','REST API Design','Unit Testing','Redis'] as $l)
        <span class="lchip"><span class="ldot"></span>{{ $l }}</span>
        @endforeach
      </div>
    </div>

  </div>
</div>

<script>
  // Animate skill bars when visible
  const bars = document.querySelectorAll('.sk-bar');
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.style.width = e.target.dataset.width;
        obs.unobserve(e.target);
      }
    });
  }, { threshold: 0.2 });
  bars.forEach(b => obs.observe(b));
</script>

@endsection
