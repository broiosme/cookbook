<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// app/Models/Recipe.php
class Recipe extends Model {
    use HasFactory; // <== ini juga
    
  protected $fillable = [
    'user_id','category_id','title','slug','origin','difficulty',
    'duration_minutes','ingredients_count','thumbnail','excerpt','tips'
  ];
  public function user(){ return $this->belongsTo(User::class); }
  public function category(){ return $this->belongsTo(Category::class); }
  public function ingredients(){ return $this->hasMany(Ingredient::class); }
  public function steps(){ return $this->hasMany(Step::class)->orderBy('step_number'); }
}
