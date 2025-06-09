<?php

namespace App\VeryBadSplit\Controleur;

use App\VeryBadSplit\Lib\ConnexionUtilisateur;
use App\VeryBadSplit\Lib\Conteneur;
use App\VeryBadSplit\Service\Exception\ServiceException;
use JsonException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\DependencyInjection\ContainerInterface;
use App\VeryBadSplit\Service\Interface\EmailServiceInterface;
use App\VeryBadSplit\Service\EmailService;
use App\VeryBadSplit\Service\Interface\UtilisateurServiceInterface;
use App\VeryBadSplit\Service\UtilisateurService;

class ControleurUtilisateurAPI extends ControleurGenerique
{
    public function __construct(
        ContainerInterface $container,
        private UtilisateurServiceInterface $utilisateurService,
        private EmailServiceInterface $emailService)
    {
        parent::__construct($container);
    }

    #[Route(path: "/api/mail/{adresseMail}", name: "validiteMailAPI", methods: ['GET'])]
    public function checkEmail(string $adresseMail): Response
    {
        try {
            $adresseMail = htmlspecialchars_decode($adresseMail);
            $this->utilisateurService->recupererUtilisateurParEmail($adresseMail);
            return new JsonResponse(["error" => "L'adresse mail est déjà associée à un utilisateur."], Response::HTTP_OK);
        } 
        catch (ServiceException $exception) {
            if ($exception->getMessage() === "Aucun compte associé à cette adresse email.") {
                return new JsonResponse('', Response::HTTP_OK);
            }
            return new JsonResponse(["error" => $exception->getMessage()], $exception->getCode());
        }
        catch (JsonException $exception) {
            return new JsonResponse(
                ["error" => "Corps de la requête mal formé"],
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    #[Route(path: "/api/login/{login}", name: "validiteLoginAPI", methods: ['GET'])]
    public function checkLogin(string $login): Response
    {
        try {
            $this->utilisateurService->recupererUtilisateurParClePrimaire($login);
            return new JsonResponse(["error" => "Le login est déjà associé à un utilisateur."], Response::HTTP_OK);
        } 
        catch (ServiceException $exception) {
            if ($exception->getMessage() === "Aucun compte associé à ce login.") {
                return new JsonResponse('', Response::HTTP_OK);
            }
            return new JsonResponse(["error" => $exception->getMessage()], $exception->getCode());
        }
        catch (JsonException $exception) {
            return new JsonResponse(
                ["error" => "Corps de la requête mal formé"],
                Response::HTTP_BAD_REQUEST
            );
        }
    }
}