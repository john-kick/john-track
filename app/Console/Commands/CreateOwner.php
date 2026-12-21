<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use InvalidArgumentException;

#[Signature('create:owner {--name=} {--username=} {--email=}')]
#[Description('Creates the Owner (admin) user')]
class CreateOwner extends Command
{
    private const string PASSWORD_ALLOWED_SPECIAL_CHARACTERS = '!"§$%&/\\{}()[]`+*~#\'-_.:,;@€<>|';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $user = User::query()->exists();
        if ($user) {
            echo 'A user already exists; skipping provisioning';
            return self::SUCCESS;
        }

        $username = $this->option('username')
            ?? $this->ask('Username', config('owner.username'));

        $userData = [
            'username' => $this->normalizeUsername($this->assertValidUsername($username)),
            'email' => $this->assertValidEmail($this->option('email')
                ?? $this->ask('Email', config('owner.email'))),
            'name' => $this->assertValidName($this->option('name')
                ?? $this->ask('Display name', config('owner.name'))),
            'password' => $this->assertValidPassword($this->secret('Password', false)),
        ];

        $user = User::create($userData);
        echo "Owner '{$user->username}' created";
        return self::SUCCESS;
    }

    /**
     * Converts the username to lowercase
     */
    private function normalizeUsername(string $username): string
    {
        return strtolower($username);
    }

    /**
     * Asserts that the username is valid and throws `InvalidArgumentException` if it is not.
     * The name is valid if it is between 3 and 64 characters long and only contains allowed characters.
     * @throws InvalidArgumentException
     * @return  string  The username that was entered
     */
    private function assertValidUsername(string $username): string
    {
        echo "Got username $username" . PHP_EOL;
        // Minlength 3
        if (strlen($username) < 3) {
            throw new InvalidArgumentException("Username must be at least 3 characters long");
        }   

        // Maxlength 64
        if (strlen($username) > 64) {
            throw new InvalidArgumentException("Username must be 64 characters or less");
        }

        // Allowed characters
        if (preg_match('/[^a-zA-Z0-9-_\.]/', $username)) {
            throw new InvalidArgumentException('Username must only contain these characters: a-z,A-Z,0-9,-,_,.');
        }

        return $username;
    }

    /**
     * Asserts that the email is valid, using `FILTER_VALIDATE_EMAIL`.
     * @throws InvalidArgumentException
     * @return  string  The email that was entered
     */
    private function assertValidEmail(string $email): string {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid email address');
        }

        return $email;
    }

    /**
     * Asserts that the display name is valid.
     * The display name is valid when it is between 3 and 64 characters long and only consists of allowed characters.
     * @throws InvalidArgumentException
     */
    private function assertValidName(string $name): string
    {
        // Minlenght 3
        if (strlen($name) < 3) {
            throw new InvalidArgumentException('Display name must be at least 3 characters long');
        }

        // Maxlength 64
        if (strlen($name) > 64) {
            throw new InvalidArgumentException('Display name must be 64 characters or less');
        }

        // Allowed characters
        if (preg_match('/[^a-zA-Z-\.]/', $name)) {
            throw new InvalidArgumentException('Display name must only contain these characters: a-z,A-Z,-,.');
        }

        return $name;
    }

    /**
     * Asserts that the password is valid.
     * The password is valid when it is between 8 and 64 characters long,
     * contains at least one lowercase, one uppercase, one number and one special character each,
     * and only contains allowed
     * @throws InvalidArgumentException
     */
    private function assertValidPassword(string $password): string {
        // Minlength 8
        if (strlen($password) < 8) {
            throw new InvalidArgumentException('Password must be at least 8 characters long');
        }

        // Maxlength 64
        if (strlen($password) > 64) {
            throw new InvalidArgumentException('Password must be 64 characters or less');
        }

        // Must contain lowercase letter
        if (!preg_match('/[a-z]/', $password)) {
            throw new InvalidArgumentException('Password must contain at least one lowercase letter');
        }

        // Must contain uppercase letter
        if (!preg_match('/[A-Z]/', $password)) {
            throw new InvalidArgumentException('Password must contain at least one uppercase letter');
        }

        // Must contain a number
        if (!preg_match('/[0-9]/', $password)) {
            throw new InvalidArgumentException('Password must contain at least one number');
        }

        // Must contain at least one special character
        $pattern = '/[' . preg_quote(self::PASSWORD_ALLOWED_SPECIAL_CHARACTERS, '/') . ']/u';

        if (preg_match($pattern, $password) !== 1) {
            throw new InvalidArgumentException(
                'Password must contain at least one accepted special character.'
                . 'Allowed special characters: ' . self::PASSWORD_ALLOWED_SPECIAL_CHARACTERS
            );
        }

        // Must contain only special characters from the allowed list
        $invalidCharacterPattern = '/[^a-zA-Z0-9'
            . preg_quote(self::PASSWORD_ALLOWED_SPECIAL_CHARACTERS, '/')
            . ']/u';

        if (preg_match($invalidCharacterPattern, $password) !== 0) {
            throw new InvalidArgumentException(
                'Password contains a character that is not allowed.'
                . 'Allowed special characters: ' . self::PASSWORD_ALLOWED_SPECIAL_CHARACTERS
            );
        }

        return $password;
    }
}
