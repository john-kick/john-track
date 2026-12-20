import { Form, Head, Link, usePage } from '@inertiajs/react';

export default function Home(): React.JSX.Element {
    const { auth } = usePage().props;

    return <>
        <Head title="John Track" />

        {auth.user ? (
            <Form action="/logout" method="post">
                <button type="submit">Sign out</button>
            </Form>
        ) : (
            <Link href="/login">Sign in</Link>
        )}

        <h1>John Track</h1>
    </>;
}
