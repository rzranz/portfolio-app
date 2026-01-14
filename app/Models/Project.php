<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class Project extends Model
    {
        use HasFactory;

        protected $fillable = [ 'title', 'slug', 'image', 'description', 'project_url', 'github_url', 'tags' ];
        protected $casts = [ 'tags' => 'array' ];

        /**
         * The technologies that belong to the project.
         */
        public function technologies()
        {
            return $this->belongsToMany(Technology::class, 'project_technology');
        }
    }