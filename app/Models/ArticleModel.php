<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table         = 'articles';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = ['titre', 'contenu', 'utilisateur_id'];

    protected $validationRules =[
        'titre' => 'required|is_unique[articles.titre]',
    ];
}
