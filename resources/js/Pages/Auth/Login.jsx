import Checkbox from '@/Components/Checkbox';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import GuestLayout from '@/Layouts/GuestLayout';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Login({ status, canResetPassword }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const submit = async (e) => {
        e.preventDefault();
        try { await window.axios.get('/sanctum/csrf-cookie'); } catch { }
        post(route('login', undefined, false), {
            preserveScroll: true,
            onFinish: () => reset('password'),
        });
    };

    return (
        <GuestLayout>
            <Head title="Masuk | Riau Berbagi" />

            {/* HEADER BRAND */}
            <div className="mb-6 sm:mb-8 text-center sm:text-left">
                <span className="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                    💚 Riau Berbagi
                    <span className="hidden sm:inline">• bersama saling menguatkan</span>
                </span>
                <h1 className="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight text-gray-900">
                    Masuk untuk <span className="text-emerald-600">Berbagi Kebaikan</span>
                </h1>
                <p className="mt-2 text-gray-600">
                    Satu akun untuk berdonasi, memantau kampanye, dan menyebarkan manfaat di Riau.
                </p>
            </div>

            {/* STATUS (mis. link verifikasi terkirim) */}
            {status && (
                <div className="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm font-medium text-emerald-800">
                    {status}
                </div>
            )}

            {/* CARD FORM */}
            <div className="relative">
                <div className="absolute -inset-0.5 rounded-2xl bg-gradient-to-r from-emerald-400 via-cyan-400 to-emerald-600 opacity-20 blur-md"></div>
                <div className="relative rounded-2xl border border-gray-100 bg-white/90 p-6 shadow-xl backdrop-blur">
                    <form onSubmit={submit} className="space-y-5">
                        {/* Email */}
                        <div>
                            <InputLabel htmlFor="email" value="Email" />
                            <TextInput
                                id="email"
                                type="email"
                                name="email"
                                value={data.email}
                                placeholder="nama@gmail.com"
                                className="mt-1 block w-full text-gray-900"
                                autoComplete="username"
                                isFocused
                                onChange={(e) => setData('email', e.target.value)}
                            />
                            <InputError message={errors.email} className="mt-2" />
                        </div>

                        {/* Password */}
                        <div>
                            <div className="flex items-center justify-between">
                                <InputLabel htmlFor="password" value="Kata sandi" />
                                {canResetPassword && (
                                    <Link
                                        href={route('password.request', undefined, false)}
                                        className="text-sm font-medium text-emerald-700 hover:underline"
                                    >
                                        Lupa kata sandi?
                                    </Link>
                                )}
                            </div>
                            <TextInput
                                id="password"
                                type="password"
                                name="password"
                                value={data.password}
                                placeholder="••••••••"
                                className="mt-1 block w-full text-gray-900"
                                autoComplete="current-password"
                                onChange={(e) => setData('password', e.target.value)}
                            />
                            <InputError message={errors.password} className="mt-2" />
                        </div>

                        {/* Remember */}
                        <div className="block">
                            <label className="flex items-center">
                                <Checkbox
                                    name="remember"
                                    checked={data.remember}
                                    onChange={(e) => setData('remember', e.target.checked)}
                                />
                                <span className="ms-2 text-sm text-gray-600">
                                    Ingat saya di perangkat ini
                                </span>
                            </label>
                        </div>

                        {/* CTA */}
                        <div className="flex items-center justify-between gap-3">
                            <p className="text-xs text-gray-500">
                                Dengan masuk, Anda mendukung misi <span className="font-semibold text-emerald-700">Riau Berbagi</span>.
                            </p>
                            <PrimaryButton className="ms-4" disabled={processing}>
                                {processing ? 'Memproses…' : 'Masuk • Riau Berbagi'}
                            </PrimaryButton>
                        </div>

                        {/* Divider & link daftar */}
                        <div className="relative my-2">
                            <div className="absolute inset-0 flex items-center">
                                <span className="w-full border-t border-gray-200" />
                            </div>
                            <div className="relative flex justify-center">
                                <span className="bg-white px-2 text-xs uppercase tracking-wide text-gray-400">
                                    belum punya akun?
                                </span>
                            </div>
                        </div>

                        <div className="text-center">
                            <Link
                                href={route('register', undefined, false)}
                                className="text-sm font-medium text-emerald-700 hover:underline"
                            >
                                Daftar sekarang
                            </Link>
                        </div>

                        {/* (opsional) login Google jika route tersedia */}
                        {/* <a
              href={route('auth.google', undefined, false)}
              className="btn mt-2 w-full border-emerald-200 bg-white text-gray-700 hover:border-emerald-300 hover:bg-emerald-50"
            >
              <span className="text-lg">🔐</span> Masuk dengan Google
            </a> */}
                    </form>
                </div>
            </div>
        </GuestLayout>
    );
}
