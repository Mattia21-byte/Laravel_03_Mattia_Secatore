<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function homepage()
    {
        return view('homepage');
    }

    public function index()
    {
    
    $articles = [
     
    [
        'id' => 1,
        'title'=>'Pesca al Salmone',
        'description'=>'Tecniche e consigli per la pesca al salmone. Scopri i migliori spot e le esche più efficaci per catturare questo pesce affascinante.',
        'category' => 'Pesca',
        'image'=>'/images/salmone.jpg',
    ],

    [
        'id' => 2,
        'title'=>'Caccia al Coniglio',
        'description'=>'Guida alla caccia al coniglio: attrezzatura e strategie. Impara come prepararti per una battuta di caccia di successo e quali sono i migliori periodi dell’anno per questa attività.',
        'category' => 'Caccia',
        'image'=>'/images/coniglio.jpg',
    ],
    
    [
        'id' => 3,
        'title'=>'Pesca alla Trota',
        'description'=>'I migliori spot e tecniche per la pesca alla trota. Scopri le tecniche più efficaci per catturare questa specie di pesce. Consigli su esche, attrezzatura e luoghi ideali per la pesca alla trota.',
        'category' => 'Pesca',
        'image'=>'/images/trota.jpg',
    

    ],

    [
        'id' => 4,
        'title'=>'Caccia al Cinghiale',
        'description'=>'Consigli per la caccia al cinghiale: equipaggiamento e tattiche. Scopri le migliori tecniche per catturare questo animale e come prepararti per una battuta di caccia di successo.',   
        'category' => 'Caccia',
        'image'=>'/images/cinghiale.jpg',
    ]
    
    ];

        return view('index', compact('articles'));
    
    }

    public function detail($id)
    {
        $articles = [
     
    [
        'id' => 1,
        'title'=>'Pesca al Salmone',
        'description'=>'Tecniche e consigli per la pesca al salmone. Scopri i migliori spot e le esche più efficaci per catturare questo pesce affascinante.',
        'category' => 'Pesca',
        'image'=>'/images/salmone.jpg',
    ],

    [
        'id' => 2,
        'title'=>'Caccia al Coniglio',
        'description'=>'Guida alla caccia al coniglio: attrezzatura e strategie. Impara come prepararti per una battuta di caccia di successo e quali sono i migliori periodi dell’anno per questa attività.',
        'category' => 'Caccia',
        'image'=>'/images/coniglio.jpg',
    ],
    
    [
        'id' => 3,
        'title'=>'Pesca alla Trota',
        'description'=>'I migliori spot e tecniche per la pesca alla trota. Scopri le tecniche più efficaci per catturare questa specie di pesce. Consigli su esche, attrezzatura e luoghi ideali per la pesca alla trota.',
        'category' => 'Pesca',
        'image'=>'/images/trota.jpg',
    

    ],

    [
        'id' => 4,
        'title'=>'Caccia al Cinghiale',
        'description'=>'Consigli per la caccia al cinghiale: equipaggiamento e tattiche. Scopri le migliori tecniche per catturare questo animale e come prepararti per una battuta di caccia di successo.',   
        'category' => 'Caccia',
        'image'=>'/images/cinghiale.jpg',
    ]
    
    ];

        foreach($articles as $article){
            if($article['id'] == $id){
                return view('detail', compact('article'));
            }
        }
    }
}
