<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'parent_id'];

    // Relationship to products
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Relationship to child categories
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Relationship to parent category
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Get all descendant category IDs (including subcategories)
    public function getAllDescendantIds()
    {
        $ids = $this->children->pluck('id')->toArray();
        foreach ($this->children as $child) {
            $ids = array_merge($ids, $child->getAllDescendantIds());
        }
        return $ids;
    }

    // Get all ancestors (excluding self), ordered from top to immediate parent
    public function ancestors()
    {
        $ancestors = [];
        $current = $this;
        while ($current->parent) {
            $ancestors[] = $current->parent;
            $current = $current->parent;
        }
        return array_reverse($ancestors);
    }

    // Get the top-most root parent (or self if no parent)
    public function getRootParent()
    {
        $root = $this;
        while ($root->parent) {
            $root = $root->parent;
        }
        return $root;
    }
}