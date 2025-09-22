<?php

namespace App\Controller;

use App\Repository\AuthRepository;
use App\Repository\UserRepository;
use App\Validator\RegisterSchema;
use App\Utils\ErrorHandler;
use App\Utils\GenerateToken;
use App\Utils\SuccessResponse;
use App\Validator\LoginSchema;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Cookie;

final class AuthController extends AbstractController
{
    private LoggerInterface $userLogger;

    public function __construct(
        private AuthRepository $authRepository,
        private UserRepository $userRepository,
        private LoggerInterface $logger, // main logger
        private ValidatorInterface $validator,
        private UserPasswordHasherInterface $passwordHasher,
        LoggerInterface $userLogger // inject userLogger here
    ) {
        $this->userLogger = $userLogger;
    }

    #[Route('/register', name: 'register_user', methods: ['POST'])]
    public function register(Request $request): JsonResponse
    {
        try {
            // 1️⃣ Retrieve JSON body
            $data = json_decode($request->getContent(), true);

            $registerSchema = new RegisterSchema();
            $registerSchema->email = $data['email'] ?? null;
            $registerSchema->password = $data['password'] ?? null;
            $registerSchema->username = $data['username'] ?? null;
            $registerSchema->role = $data['role'] ?? null;

            // 2️⃣ Validate input
            $errors = $this->validator->validate($registerSchema);

            if (count($errors) > 0) {
                $messages = [];
                foreach ($errors as $error) {
                    $messages[] = $error->getMessage();
                }
                throw new ErrorHandler(implode("; ", $messages), 400);
            }

            // 3️⃣ Check if user already exists
            if ($this->userRepository->existUserByEmail($registerSchema->email)) {
                throw new ErrorHandler("This email already exists", 409);
            }

            // 4️⃣ Hash password
            $hashedPassword = $this->passwordHasher->hashPassword(
                new \App\Entity\User(),
                $registerSchema->password
            );

            // 5️⃣ Register user
            $role = $registerSchema->role ? \App\Type\UserRole::from($registerSchema->role) : null;
            $user = $this->authRepository->register(
                $registerSchema->email,
                $hashedPassword,
                $registerSchema->username,
                $role
            );

            // Generate JWT token
            $token = GenerateToken::generate($user->getId(), $user->getRole(), '3600'); // 1 hour
            $tokenCookie = Cookie::create('token')
                ->withValue($token)
                ->withHttpOnly(true)
                ->withSecure(true)
                ->withSameSite('Strict')
                ->withPath('/');

            $isAuthCookie = Cookie::create('isAuth')
                ->withValue("true")
                ->withHttpOnly(true)
                ->withSecure(true)
                ->withSameSite('Strict')
                ->withPath('/');

            // Use real JsonResponse
            $response = new JsonResponse([
                'status' => 'success',
                'message' => 'User create successfully',
                'data' => ['token' => $token] // You can remove this if you don't want JS to see it
            ], 201);

            // Attach both cookies to response
            $response->headers->setCookie($tokenCookie);
            $response->headers->setCookie($isAuthCookie);

            return $response;


        } catch (ErrorHandler $e) {
            return $e->toResponse();
        } catch (\Exception $e) {
            $this->userLogger->critical('Unexpected register error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return (new ErrorHandler("Internal server error", 500))->toResponse();
        }
    }

    #[Route('/login', name: 'login_user', methods: ['POST'])]
    public function login(Request $request): JsonResponse
    {
        try {
            // 1️⃣ Get data from JSON body
            $data = json_decode($request->getContent(), true);
            $email = $data['email'] ?? null;
            $password = $data['password'] ?? null;

            // 2️⃣ Validate using LoginSchema
            $schema = new LoginSchema();
            $schema->email = $email;
            $schema->password = $password;

            $errors = $this->validator->validate($schema);
            if (count($errors) > 0) {
                $messages = [];
                foreach ($errors as $error) {
                    $messages[] = $error->getMessage();
                }
                throw new ErrorHandler(implode("; ", $messages), 400);
            }

            // 3️⃣ Check if user exists
            $user = $this->userRepository->getUserByEmail($schema->email);
            if (!$user) {
                throw new ErrorHandler("Email does not exist", 404);
            }

            // 4️⃣ Check password
            if (!password_verify($schema->password, $user->getPassword())) {
                throw new ErrorHandler("Wrong password", 401);
            }

            // 5️⃣ Generate JWT token
            $token = GenerateToken::generate($user->getId(), $user->getRole(), '3600'); // 1 hour

            $tokenCookie = Cookie::create('token')
                ->withValue($token)
                ->withHttpOnly(true)
                ->withSecure(true)
                ->withSameSite('Strict')
                ->withPath('/');

            $isAuthCookie = Cookie::create('isAuth')
                ->withValue("true")
                ->withHttpOnly(true)
                ->withSecure(true)
                ->withSameSite('Strict')
                ->withPath('/');

            // Use real JsonResponse
            $response = new JsonResponse([
                'status' => 'success',
                'message' => 'User logged in successfully',
                'data' => ['token' => $token] // You can remove this if you don't want JS to see it
            ], 200);

            // Attach both cookies to response
            $response->headers->setCookie($tokenCookie);
            $response->headers->setCookie($isAuthCookie);

            return $response;



        } catch (ErrorHandler $e) {
            return $e->toResponse();
        } catch (\Exception $e) {
            $this->userLogger->critical('Unexpected login error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return (new ErrorHandler("Internal server error", 500))->toResponse();
        }
    }

    #[Route('/login', name: 'login_page', methods: ['GET'])]
    public function loginPage(): Response
    {
        return $this->render('pages/login/login.html.twig');
    }

    #[Route('/register', name: 'register_page', methods: ['GET'])]
    public function registerPage(): Response
    {
        return $this->render('pages/register/register.html.twig');
    }


    #[Route('/logout', name: 'logout_app', methods: ['POST'])]
    public function logout(): Response
    {
        try {
            // 1️⃣ Create expired cookies with an old date to delete them
            $expiredCookieToken = Cookie::create('token')
                ->withValue('')  // Set an empty value for the cookie
                ->withExpires(new \DateTime('1970-01-01 00:00:00'))  // Set expiration to a date in the past (1970-01-01)
                ->withHttpOnly(true)  // Set HttpOnly flag (can't be accessed via JavaScript)
                ->withSecure(true)  // Ensure the cookie is sent over HTTPS only
                ->withSameSite('Strict')  // SameSite policy for cross-site requests
                ->withPath('/');  // Cookie valid for the entire site

            $expiredCookieIsAuth = Cookie::create('isAuth')
                ->withValue('')  // Set an empty value for the cookie
                ->withExpires(new \DateTime('1970-01-01 00:00:00'))  // Expiration date in the past
                ->withHttpOnly(true)  // HttpOnly flag
                ->withSecure(true)  // Secure flag
                ->withSameSite('Strict')  // SameSite policy
                ->withPath('/');  // Valid for the whole site

            // 2️⃣ Prepare a successful response with the expired cookies
            $response = new JsonResponse([
                'status' => 'success',
                'message' => 'User logged out successfully'
            ], 200);

            // 3️⃣ Attach the expired cookies to the response
            $response->headers->setCookie($expiredCookieToken);
            $response->headers->setCookie($expiredCookieIsAuth);

            // 4️⃣ Return the response
            return $response;

        } catch (\Exception $e) {
            // Log any unexpected errors
            $this->userLogger->critical('Unexpected logout error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Return an error response with status 500 (Internal Server Error)
            return (new ErrorHandler("Internal server error", 500))->toResponse();
        }
    }


}
