<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\RecipeRepository;

final class RecipeController extends AbstractController
{
    #[Route('/recipes', name: 'app_recipes')]
    public function index(RecipeRepository $recipeRepository): Response
    {

        // $recipes = $recipeRepository->findAll();
        $recipes = $recipeRepository->findBy([], ['duration' => 'ASC']);

        return $this->render('recipe/index.html.twig', [
            'controller_name' => 'RecipeController',
            'recipes' => $recipes,
            'nbRecipes' => count($recipes),
        ]);
    }
    
    #[Route('/recipes/{id}', name: 'app_recipe_detail')]
    public function detail(int $id, RecipeRepository $recipeRepository): Response
    {
        $maRecette = $recipeRepository->find($id);

        if (!$maRecette) {
            return $this->createNotFoundException('Cette recette n\'existe pas');
        }
        return $this->render('recipe/detail.html.twig', [
            'recipeAAfficher' => $maRecette
        ]);
    }

    #[Route('/recipes/author/{author}', name: 'app_recipe_author')]
    public function author(string $author, RecipeRepository $recipeRepository): Response
    {
        // $auteurs = $recipeRepository->findBy(['author' => $author]);
        $auteurs = $recipeRepository->findBy(['author' => $author], ['duration' => 'ASC']);

        if (!$auteurs) {
            return $this->createNotFoundException('L\'autheur n\'existe pas');
        }
        return $this->render('recipe/author.html.twig', [
            'authorAAfficher' => $auteurs,
            'author' => $author,
            'nbRecipes' => count($auteurs),
        ]);
    }
    #[Route('/recipes/difficulty/{level}', name: 'app_recipe_difficulty')]
    public function difficulty(string $level, RecipeRepository $recipeRepository): Response
    {
        $recipes = $recipeRepository->findBy(['difficulty' => $level]);

        if (!$recipes) {
            return $this->createNotFoundException('Le niveau n\'existe pas');
        }
        return $this->render('recipe/difficulty.html.twig', [
            'difficultyAAfficher' => $recipes,
            'difficulty' => $level,
            'nbRecipes' => count($recipes),
        ]);
    }
}
