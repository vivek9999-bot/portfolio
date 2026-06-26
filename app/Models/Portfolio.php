<?php
// app/Models/Portfolio.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Portfolio extends Model {
    protected $fillable = ['name','tagline','bio','about','about_extra','email','phone','location','avatar','resume_url','github','linkedin','twitter','years_experience','projects_count','clients_count'];
}
