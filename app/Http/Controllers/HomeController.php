<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offre;
use App\Models\Competition;

class HomeController extends Controller
{
    public function index()
    {
        // Récupérer toutes les offres (ou trier selon besoin)
        $offres = Offre::all();
        $competitions = Competition::all();
$images = [
    '/storage/members/salle.jpg',//homme en salle 
    '/storage/members/salle8.jpg',
    '/storage/members/salle2.jpg',
    '/storage/members/salle3.jpg',
    '/storage/members/salle4.jpg',
    '/storage/members/salle5.jpg',
    '/storage/members/salle6.jpg', 
    '/storage/members/salle7.jpg',
    // femme en salle

];
$imagesfemme = [
    '/storage/members/sallefemme.jpg',//femme en salle 
    '/storage/members/sallefemme4.jpg',
    '/storage/members/sallefemme6.jpg',
    '/storage/members/sallefemme3.jpg',
    '/storage/members/sallefemme1.jpg',
    '/storage/members/sallefemme2.jpg',
    '/storage/members/sallefemme7.jpg', 
    '/storage/members/sallefemme8.jpg',
    // femme en salle

];

        // Envoyer les offres à la vue home
        return view('home', compact('offres',"competitions",'images','imagesfemme'));
    }
}
