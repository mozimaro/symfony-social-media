<?php

namespace App\Controller;

use App\Entity\Post;
use App\Event\AuthEvent;
use App\Repository\PostRepository;
use App\Utils\ErrorHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

final class HomeController extends AbstractController
{
    public function __construct(
        private EventDispatcherInterface $dispatcher,
        private LoggerInterface $logger, // main logger
    ) {

    }

    #[Route('/', name: 'home_page', methods: ['GET'])]
    public function getHome(PostRepository $postRepository, Request $request)
    {
        try {
            // 0️⃣ Dispatch AuthEvent to check token


            $isAuth = $request->cookies->get('isAuth');
            $token = $request->cookies->get('token');


            // Check if user is authenticated
            if (!$isAuth) {
                // If not authenticated, redirect to login page
                return $this->redirectToRoute('login_page'); // 'login' should be the route name for the login page
            }
            $event = new AuthEvent($request);
            $this->dispatcher->dispatch($event);
            if ($event->hasResponse()) {
                return $event->getResponse();
            }
            $decodedToken = $request->attributes->get('decoded_token');
            $userId = $decodedToken->id;
            $this->logger->info('decodedToken: ' . json_encode($decodedToken)); // Make sure it's encoded as a string

            // 1️⃣ Get posts from repository
            $posts = $postRepository->getPosts();
            $this->logger->info('posts: ' . json_encode($posts));

            // 🔹 Set base URL for images
            Post::setBaseUrl($request->getSchemeAndHttpHost());

            // 2️⃣ Render template with posts
            return $this->render('pages/home/index.html.twig', [
                'posts' => $posts,
                "userId" => $userId
                // "isAuth" => $isAuth,
            ]);
        } catch (ErrorHandler $e) {
            return $e->toResponse();
        } catch (\Exception $e) {
            $this->logger->critical('get Home error', [
                "status" => "fail",
                "message" => $e->getMessage(), // error message
                "trace" => $e->getTraceAsString(), // stack trace details
            ]);
            // Return an error response with status 500 (Internal Server Error)
            return (new ErrorHandler("Internal server error", 500))->toResponse();
        }
    }


}
