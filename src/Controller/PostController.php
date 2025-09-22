<?php

namespace App\Controller;

use App\Event\AuthEvent;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Validator\CreatePostSchema;
use App\Utils\ErrorHandler;
use App\Utils\SuccessResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Psr\Log\LoggerInterface;

final class PostController extends AbstractController
{
    private LoggerInterface $postLogger;

    public function __construct(
        private PostRepository $postRepository,
        private UserRepository $userRepository,
        private ValidatorInterface $validator,
        private EventDispatcherInterface $dispatcher, // inject dispatcher
        private LoggerInterface $logger, // main logger
        LoggerInterface $postLogger // inject postLogger here
    ) {
        $this->postLogger = $postLogger;
    }

    #[Route('/posts', name: 'create_post', methods: ['POST'])]
    public function create(Request $request): Response
    {
        try {
            // 0️⃣ Dispatch AuthEvent to check token
            $event = new AuthEvent($request);
            $this->dispatcher->dispatch($event);
            if ($event->hasResponse()) {
                return $event->getResponse();
            }

            // 1️⃣ Get form-data
            $title = $request->request->get('title');
            $description = $request->request->get('description');
            $imageFile = $request->files->get('image');

            // 2️⃣ Validation
            $schema = new CreatePostSchema();
            $schema->title = $title;
            $schema->description = $description;
            $schema->image = $imageFile;

            $errors = $this->validator->validate($schema);
            if (count($errors) > 0) {
                $messages = [];
                foreach ($errors as $error) {
                    $messages[] = $error->getMessage();
                }
                throw new ErrorHandler(implode("; ", $messages), 400);
            }

            // 3️⃣ Get user from decoded token
            $decodedToken = $request->attributes->get('decoded_token');
            if (!$decodedToken || !isset($decodedToken->id)) {
                throw new ErrorHandler("Invalid token or user id not found", 401);
            }

            $user = $this->userRepository->find($decodedToken->id);
            if (!$user) {
                throw new ErrorHandler("User not found", 404);
            }

            // 4️⃣ Upload image
            $fileName = uniqid() . '.' . $imageFile->guessExtension();
            $imageFile->move(
                $this->getParameter('kernel.project_dir') . '/public/uploads/posts',
                $fileName
            );

            // 5️⃣ Create post
            $post = $this->postRepository->createPost(
                $title,
                '/uploads/posts/' . $fileName,
                $description,
                $user
            );

            $this->postLogger->info('create post success', [
                'id' => $post->getId(),
                'title' => $post->getTitle(),
            ]);

            // 6️⃣ Success response
            $response = new SuccessResponse(
                message: "Post created successfully",
                data: [
                    'id' => $post->getId(),
                    'title' => $post->getTitle(),
                    'description' => $post->getDescription(),
                    'image' => $post->getImage(),
                    'user' => $post->getUser()->getId()
                ]
            );

            return new JsonResponse($response, 201);

        } catch (ErrorHandler $error) {
            return $error->toResponse();
        } catch (\Exception $error) {
            $this->postLogger->critical('create post error', [
                'message' => $error->getMessage(),
                'file'    => $error->getFile(),
                'line'    => $error->getLine(),
                'trace'   => $error->getTraceAsString(),
            ]);
            return (new ErrorHandler("Internal server error", 500))->toResponse();
        }
    }
}
