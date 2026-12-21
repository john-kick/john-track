<?php

namespace Tests\Feature\Console\Commands;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\PendingCommand;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CreateOwnerTest extends TestCase
{
    use RefreshDatabase;

    private const string OWNER_USERNAME = 'admin';
    private const string PASSWORD_ALLOWED_SPECIAL_CHARACTERS = '!"§$%&/\\{}()[]`+*~#\'-_.:,;@€<>|';

    public function test_create_owner_with_valid_input_creates_owner(): void
    {
        $this->invoke_command();
        $this->assertTrue(User::query()->where('username', '=', self::OWNER_USERNAME)->exists());
    }

    #[DataProvider('data_provider_invalid_username')]
    public function test_create_owner_with_invalid_username_does_not_create_owner(
        string $username,
        string $expectedErrorMessage
    ): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIsOrContains($expectedErrorMessage);
        $this->invoke_command(username: $username);

        // User must not be created
        $this->assertFalse(User::query()->exists());
    }

    public static function data_provider_invalid_username(): iterable
    {
        yield 'Empty' => ['username' => '', 'expectedErrorMessage' => 'Username must be at least 3 characters long'];
        yield 'Less than 3 characters' => ['username' => 'ab', 'expectedErrorMessage' => 'Username must be at least 3 characters long'];
        yield 'More than 64 characters' => ['username' => str_repeat('a', 65), 'expectedErrorMessage' => 'Username must be 64 characters or less'];
        yield 'Invalid characters' => ['username' => '!"§$%&/(', 'expectedErrorMessage' => 'Username must only contain these characters: a-z,A-Z,0-9,-,_,.'];
    }

    #[DataProvider('data_provider_invalid_email')]
    public function test_create_owner_with_invalid_email_does_not_create_owner(string $email): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIsOrContains('Invalid email address');
        $this->invoke_command(email: $email);

        // User must not be created
        $this->assertFalse(User::query()->exists());
    }
    
    public static function data_provider_invalid_email(): iterable
    {
        yield 'Empty' => ['email' => ''];
        yield 'Invalid' => ['email' => 'invalid_email'];
    }

    #[DataProvider('data_provider_invalid_display_name')]
    public function test_create_owner_with_invalid_display_name_does_not_create_owner(string $name, string $expectedErrorMessage): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIsOrContains($expectedErrorMessage);
        $this->invoke_command(name: $name);

        // User must not be created
        $this->assertFalse(User::query()->exists());
    }

    public static function data_provider_invalid_display_name(): iterable
    {
        yield 'Empty' => ['name' => '', 'expectedErrorMessage' => 'Display name must be at least 3 characters long'];
        yield 'Less than 3 characters' => ['name' => 'ab', 'expectedErrorMessage' => 'Display name must be at least 3 characters long'];
        yield 'More than 64 characters' => ['name' => str_repeat('a', 65), 'expectedErrorMessage' => 'Display name must be 64 characters or less'];
        yield 'Invalid characters' => ['name' => '!"§$%&/(', 'expectedErrorMessage' => 'Display name must only contain these characters: a-z,A-Z,-,.'];
    }

    #[DataProvider('data_provider_invalid_password')]
    public function test_create_owner_with_invalid_password_does_not_create_owner(string $password, string $expectedErrorMessage): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIsOrContains($expectedErrorMessage);
        $this->invoke_command(password: $password);

        // User must not be created
        $this->assertFalse(User::query()->exists());
    }

    public static function data_provider_invalid_password(): iterable
    {
        yield 'Empty' => ['password'=> '', 'expectedErrorMessage' => 'Password must be at least 8 characters long'];
        yield 'Too short' => ['password'=> '1234567', 'expectedErrorMessage' => 'Password must be at least 8 characters long'];
        yield 'Too long' => ['password'=> str_repeat('a', 65), 'expectedErrorMessage' => 'Password must be 64 characters or less'];
        yield 'No lowercase letter' => ['password'=> 'TESTPASSWORD123!', 'expectedErrorMessage' => 'Password must contain at least one lowercase letter'];
        yield 'No uppercase letter' => ['password'=> 'testpassword123!', 'expectedErrorMessage' => 'Password must contain at least one uppercase letter'];
        yield 'No number' => ['password'=> 'TestPassword!', 'expectedErrorMessage' => 'Password must contain at least one number'];
        yield 'No special character' => ['password'=> 'TestPassword123', 'expectedErrorMessage' => 'Password must contain at least one accepted special character'];
        yield 'Unallowed special character' => ['password' => 'TestPassword123!°', 'expectedErrorMessage' => 'Password contains a character that is not allowed'];
    }

    public function test_all_allowed_special_characters_are_accepted(): void
    {
        $this->invoke_command(password: 'aA1' . self::PASSWORD_ALLOWED_SPECIAL_CHARACTERS);
        $this->assertTrue(User::query()->where('username', '=', self::OWNER_USERNAME)->exists());
    }

    private function invoke_command(
        string $username = self::OWNER_USERNAME,
        string $email = 'admin@server-kicker.de',
        string $name = 'Admin',
        string $password = 'TestPassword123!',
    ): PendingCommand {
        return $this->artisan('create:owner')
            ->expectsQuestion('Username', $username)
            ->expectsQuestion('Email', $email)
            ->expectsQuestion('Display name', $name)
            ->expectsQuestion('Password', $password)
            ->assertExitCode(0);
    }
}
