<?php

namespace App\VeryBadSplit\Controleur;

use App\VeryBadSplit\Lib\ConnexionUtilisateur;
use App\VeryBadSplit\Lib\Conteneur;
use App\VeryBadSplit\Service\DepenseService;
use App\VeryBadSplit\Service\EvenementService;
use App\VeryBadSplit\Service\Exception\ServiceException;
use JsonException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ControleurUtilisateurAPI extends ControleurGenerique
{
    private static function getUtilisateurService(): UtilisateurService
    {
        return Conteneur::recupererService("utilisateurService");
    }

    public static function getEmailService(): EmailService{
        return Conteneur::recupererService("emailService");
    }

    #[Route(path: "/api/mail/{adresseMail}", name: "validiteMailAPI", methods: ['GET'])]
    public static function checkEmail(string $adresseMail): Response
    {
        try {
            $adresseMail = htmlspecialchars_decode($adresseMail);
            self::getUtilisateurService()->recupererUtilisateurParEmail($adresseMail);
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
    public static function checkLogin(string $login): Response
    {
        try {
            self::getUtilisateurService()->recupererUtilisateurParClePrimaire($login);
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