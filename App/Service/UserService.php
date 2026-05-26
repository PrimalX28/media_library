<?php

namespace App\Service;

use App\Contract\UserRepositoryInterface;
use App\Service\UserValidator;
use App\Model\User;

class UserService
{
    private UserRepositoryInterface $userRepo;
    private UserValidator $validator;

    public function __construct(
        UserRepositoryInterface $userRepo,
        UserValidator $validator
    ) {
        $this->userRepo = $userRepo;
        $this->validator = $validator;
    }

    // public function register(
    //     string $name,
    //     string $email,
    //     string $password
    // ): array {
    public function register(
    string $name,
    string $email,
    string $password
): array {

    $data = [
        'name' => $name,
        'email' => $email,
        'password' => $password
    ];

    $errors = $this->validator->validate(
        $data,
        User::rules()
    );

    if (!empty($errors)) {
        return [
            'errors' => $errors
        ];
    }

    $this->userRepo->create([
        'name' => $name,
        'email' => $email,
        'password' => password_hash(
            $password,
            PASSWORD_BCRYPT
        )
    ]);

    return [
        'success' => true
    ];
}

    //     $errors = $this->validator->validateRegister(
    //         $name,
    //         $email,
    //         $password
    //     );

    //     if (!empty($errors)) {
    //         return [
    //             'errors' => $errors
    //         ];
    //     }

    //     $hashedPassword = password_hash(
    //         $password,
    //         PASSWORD_BCRYPT
    //     );

    //     $this->userRepo->create([
    //         'name' => $name,
    //         'email' => $email,
    //         'password' => $hashedPassword
    //     ]);

    //     return [
    //         'success' => true
    //     ];
    // }

//     public function login(
//         string $email,
//         string $password
//     ): array {

//         $errors = $this->validator->validateLogin(
//             $email,
//             $password
//         );

//         if (!empty($errors)) {
//             return [
//                 'errors' => $errors
//             ];
//         }

//         $user = $this->userRepo->findByEmail($email);

//         if (!$user) {
//             return [
//                 'error' => 'User not found'
//             ];
//         }

//         if (!password_verify(
//             $password,
//             $user['password']
//         )) {
//             return [
//                 'error' => 'Invalid password'
//             ];
//         }

//         $_SESSION['user'] = $user;

//         return [
//             'success' => true
//         ];
//     }

//     public function logout(): void
//     {
//         unset($_SESSION['user']);
//         session_destroy();
//     }
// }
public function login(
    string $email,
    string $password
): array {

    $data = [
        'email' => $email,
        'password' => $password
    ];

    $errors = $this->validator->validate(
        $data,
        User::loginRules()
    );

    if (!empty($errors)) {
        return [
            'errors' => $errors
        ];
    }

    $user = $this->userRepo->findByEmail($email);

    if (!$user) {
        return [
            'errors' => [
                'email' => 'User not found'
            ]
        ];
    }

    if (
        !password_verify(
            $password,
            $user['password']
        )
    ) {
        return [
            'errors' => [
                'password' => 'Invalid password'
            ]
        ];
    }

    $_SESSION['user'] = $user;

    return [
        'success' => true
    ];
}
}