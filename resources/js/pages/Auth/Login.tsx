import { Form, Head } from '@inertiajs/react';

export default function Login() {
    return (
        <main>
            <Head title="Sign in" />
            <h1>Sign in</h1>

            <Form action="/login" method="post" resetOnError={['password']}>
                {({ errors, processing}) => (
                    <>
                        <div>
                            <label htmlFor="email">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autoComplete="username"
                                required
                                className="focus-visible:outline-2 focus-visible:outline-offset-2"
                                aria-invalid={Boolean(errors.email)}
                                aria-describedby={errors.email ? 'email-error' : undefined}
                            />
                            {errors.email && (
                                <p id="email-error" role="alert">{errors.email}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="password">Password</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autoComplete="current-password"
                                required
                                className="focus-visible:outline-2 focus-visible:outline-offset-2"
                                aria-invalid={Boolean(errors.password)}
                                aria-describedby={errors.password ? 'password-error' : undefined}
                            />
                        </div>

                        <button
                            type="submit"
                            disabled={processing}
                            className="focus-visible:outline-2 focus-visible:outline-offset-2"
                        >
                            {processing ? 'Signing in...' : 'Sign in'}
                        </button>
                    </>
                )}
            </Form>
        </main>
    );
}