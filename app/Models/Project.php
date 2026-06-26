<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Project extends Model {
    protected $fillable = ['title','description','tech_stack','thumbnail','live_url','github_url','featured','sort_order'];
    protected $casts = ['featured'=>'boolean'];
}
