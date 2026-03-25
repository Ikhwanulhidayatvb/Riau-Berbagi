import InputError from '@/Components/InputError';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import GuestLayout from '@/Layouts/GuestLayout';
import { Head, useForm, Link } from '@inertiajs/react';

export default function ForgotPassword({ status }) {
    const { data, setData, post, processing, errors } = useForm({
        email: '',
    });

    const submit = async (e) => {
        e.preventDefault();
        // siapkan CSRF cookie agar tidak perlu klik dua kali
        try { await window.axios.get('/sanctum/csrf-cookie'); } catch { }
        post(route('password.email', undefined, false), { preserveScroll: true });
    };

    return (
        <GuestLayout>
            <Head title="Lupa Kata Sandi | Riau Berbagi" />

            {/* HEADER BRAND */}
            <div className="mb-6 sm:mb-8 text-center sm:text-left">
                <span className="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                    💚 Riau Berbagi
                    <span className="hidden sm:inline">• pulihkan aksesmu dengan mudah</span>
                </span>
                <h1 className="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight text-gray-900">
                    Lupa <span className="text-emerald-600">Kata Sandi</span>?
                </h1>
                <p className="mt-2 text-gray-600">
                    Masukkan email yang terdaftar. Kami akan kirim tautan untuk mengatur ulang kata sandimu.
                </p>
            </div>

            {/* STATUS SUKSES */}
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
                        <div>
                            <label htmlFor="email" className="block text-sm font-medium text-gray-700">
                                Email terdaftar
                            </label>
                            <TextInput
                                id="email"
                                type="email"
                                name="email"
                                value={data.email}
                                placeholder="nama@contoh.com"
                                className="mt-1 block w-full"
                                isFocused
                                autoComplete="username"
                                onChange={(e) => setData('email', e.target.value)}
                            />
                            <InputError message={errors.email} className="mt-2" />
                        </div>

                        <div className="flex items-center justify-between gap-3">
                            <p className="text-xs text-gray-500">
                                Pastikan kamu punya akses ke email tersebut, ya.
                            </p>
                            <PrimaryButton className="ms-4" disabled={processing}>
                                {processing ? 'Mengirim…' : 'Kirim Tautan Reset'}
                            </PrimaryButton>
                        </div>

                        <div className="text-center">
                            <Link
                                href={route('login', undefined, false)}
                                className="text-sm font-medium text-emerald-700 hover:underline"
                            >
                                Kembali ke halaman masuk
                            </Link>
                        </div>
                    </form>
                </div>
            </div>
        </GuestLayout>
    );
}
