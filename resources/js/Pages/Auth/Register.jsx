import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import GuestLayout from '@/Layouts/GuestLayout';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Register() {
    const { data, setData, post, processing, errors, reset } = useForm({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
    });

    const submit = async (e) => {
        e.preventDefault();
        // siapkan CSRF cookie agar tidak perlu klik dua kali
        try { await window.axios.get('/sanctum/csrf-cookie'); } catch { }
        post(route('register', undefined, false), {
            preserveScroll: true,
            onFinish: () => reset('password', 'password_confirmation'),
        });
    };

    return (
        <GuestLayout>
            <Head title="Daftar | Riau Berbagi" />

            {/* HEADER BRAND */}
            <div className="mb-6 sm:mb-8 text-center sm:text-left">
                <span className="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                    💚 Riau Berbagi
                    <span className="hidden sm:inline">• mulai kebaikan dari sekarang</span>
                </span>
                <h1 className="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight text-gray-900">
                    Buat Akun & <span className="text-emerald-600">Mulai Berbagi</span>
                </h1>
                <p className="mt-2 text-gray-600">
                    Dengan akun Riau Berbagi, kamu bisa berdonasi, mengikuti kampanye, dan memantau dampaknya.
                </p>
            </div>

            {/* CARD FORM */}
            <div className="relative">
                <div className="absolute -inset-0.5 rounded-2xl bg-gradient-to-r from-emerald-400 via-cyan-400 to-emerald-600 opacity-20 blur-md"></div>
                <div className="relative rounded-2xl border border-gray-100 bg-white/90 p-6 shadow-xl backdrop-blur">
                    <form onSubmit={submit} className="space-y-5">
                        {/* Nama */}
                        <div>
                            <InputLabel htmlFor="name" value="Nama lengkap" />
                            <TextInput
                                id="name"
                                name="name"
                                value={data.name}
                                placeholder="Nama kamu"
                                className="mt-1 block text-gray-900 w-full"
                                autoComplete="name"
                                isFocused
                                onChange={(e) => setData('name', e.target.value)}
                                required
                            />
                            <InputError message={errors.name} className="mt-2" />
                        </div>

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
                                onChange={(e) => setData('email', e.target.value)}
                                required
                            />
                            <InputError message={errors.email} className="mt-2" />
                        </div>

                        {/* Password */}
                        <div>
                            <InputLabel htmlFor="password" value="Kata sandi" />
                            <TextInput
                                id="password"
                                type="password"
                                name="password"
                                value={data.password}
                                placeholder="Minimal 8 karakter"
                                className="mt-1 block w-full text-gray-900"
                                autoComplete="new-password"
                                onChange={(e) => setData('password', e.target.value)}
                                required
                            />
                            {/* catatan: error 'confirmed' biasanya muncul di errors.password */}
                            <InputError message={errors.password} className="mt-2" />
                        </div>

                        {/* Konfirmasi Password */}
                        <div>
                            <InputLabel htmlFor="password_confirmation" value="Konfirmasi kata sandi" />
                            <TextInput
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                value={data.password_confirmation}
                                placeholder="Ulangi kata sandi"
                                className="mt-1 block w-full text-gray-900"
                                autoComplete="new-password"
                                onChange={(e) => setData('password_confirmation', e.target.value)}
                                required
                            />
                            {/* biasanya tidak terisi; boleh dibiarkan untuk berjaga-jaga */}
                            <InputError message={errors.password_confirmation} className="mt-2" />
                        </div>

                        {/* Tips singkat */}
                        <p className="text-xs text-gray-500">
                            Gunakan kombinasi huruf, angka, dan tanda baca agar akunmu aman.
                        </p>

                        {/* CTA */}
                        <div className="flex items-center justify-between gap-3">
                            <p className="text-xs text-gray-500">
                                Dengan mendaftar, kamu mendukung misi <span className="font-semibold text-emerald-700">Riau Berbagi</span>.
                            </p>
                            <PrimaryButton className="ms-4" disabled={processing}>
                                {processing ? 'Mendaftarkan…' : 'Daftar • Riau Berbagi'}
                            </PrimaryButton>
                        </div>

                        {/* Divider & link login */}
                        <div className="relative my-2">
                            <div className="absolute inset-0 flex items-center">
                                <span className="w-full border-t border-gray-200" />
                            </div>
                            <div className="relative flex justify-center">
                                <span className="bg-white px-2 text-xs uppercase tracking-wide text-gray-400">
                                    sudah punya akun?
                                </span>
                            </div>
                        </div>

                        <div className="text-center">
                            <Link
                                href={route('login', undefined, false)}
                                className="text-sm font-medium text-emerald-700 hover:underline"
                            >
                                Masuk sekarang
                            </Link>
                        </div>
                    </form>
                </div>
            </div>
        </GuestLayout>
    );
}
