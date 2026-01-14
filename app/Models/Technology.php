<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class Technology extends Model
    {
        use HasFactory;

        protected $fillable = [ 'name', 'icon_path' ];

        /**
         * The projects that belong to the technology.
         */
        public function projects()
        {
            return $this->belongsToMany(Project::class, 'project_technology');
        }
    }