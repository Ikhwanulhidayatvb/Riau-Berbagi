import InputError from "@/Components/InputError";
import InputLabel from "@/Components/InputLabel";
import PrimaryButton from "@/Components/PrimaryButton";
import TextInput from "@/Components/TextInput";
import { Transition } from "@headlessui/react";
import { Link, useForm, usePage } from "@inertiajs/react";

export default function UpdateProfileInformation({
    mustVerifyEmail,
    status,
    className = "",
}) {
    const user = usePage().props.auth.user;

    const { data, setData, patch, errors, processing, recentlySuccessful } =
        useForm({
            name: user.name ?? "",
            email: user.email ?? "",
        });

    const submit = (e) => {
        e.preventDefault();
        patch(route("profile.update"));
    };

    const initials = (user?.name || "?")
        .split(" ")
        .map((p) => p[0])
        .join("")
        .slice(0, 2)
        .toUpperCase();

    const isUnverified = mustVerifyEmail && user.email_verified_at === null;

    return (
        <section
            className={
                "relative " +
                className
            }
            aria-labelledby="profile-title"
        >
            {/* Card */}
            <div className="rounded-2xl border bg-white/80 backdrop-blur shadow-sm ring-1 ring-emerald-100">
                {/* Header */}
                <div className="flex items-center gap-4 border-b px-5 py-4">
                    <div className="grid h-12 w-12 place-items-center rounded-full bg-gradient-to-br from-emerald-500 to-teal-500 text-white font-bold">
                        {initials}
                    </div>
                    <div className="min-w-0">
                        <h2
                            id="profile-title"
                            className="text-lg md:text-xl font-semibold text-gray-900"
                        >
                            Profil Akun
                        </h2>
                        <p className="text-sm text-gray-600">
                            Perbarui nama dan alamat email kamu.
                        </p>
                    </div>
                    {/* Verified badge */}
                    {!isUnverified ? (
                        <span className="ml-auto inline-flex items-center gap-1 rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-100">
                            <svg
                                className="h-4 w-4"
                                viewBox="0 0 24 24"
                                fill="currentColor"
                            >
                                <path d="M9 12.75 11.25 15l3.75-4.5 1.5 1.25L11.25 18 7.5 14.25l1.5-1.5z" />
                            </svg>
                            Email terverifikasi
                        </span>
                    ) : (
                        <span className="ml-auto inline-flex items-center gap-1 rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700 ring-1 ring-amber-200">
                            <svg
                                className="h-4 w-4"
                                viewBox="0 0 24 24"
                                fill="currentColor"
                            >
                                <path d="M12 2 2 7l10 5 10-5-10-5zm0 7 10-5v13H2V4l10 5z" />
                            </svg>
                            Email belum terverifikasi
                        </span>
                    )}
                </div>

                {/* Form */}
                <form onSubmit={submit} className="px-5 py-6">
                    <div className="grid gap-5 md:grid-cols-2">
                        {/* Name */}
                        <div className="md:col-span-1">
                            <InputLabel htmlFor="name" value="Nama Lengkap" />
                            <TextInput
                                id="name"
                                className="mt-1 block w-full rounded-xl border-gray-300 text-gray-900 focus:border-emerald-500 focus:ring-emerald-500"
                                value={data.name}
                                onChange={(e) => setData("name", e.target.value)}
                                required
                                isFocused
                                autoComplete="name"
                                placeholder="Nama kamu"
                            />
                            <InputError className="mt-2" message={errors.name} />
                        </div>

                        {/* Email */}
                        <div className="md:col-span-1">
                            <div className="flex items-center justify-between">
                                <InputLabel htmlFor="email" value="Email" />
                                {isUnverified && (
                                    <span className="text-xs text-amber-600">Perlu verifikasi</span>
                                )}
                            </div>
                            <TextInput
                                id="email"
                                type="email"
                                className="mt-1 block w-full rounded-xl border-gray-300 text-gray-900 focus:border-emerald-500 focus:ring-emerald-500"
                                value={data.email}
                                onChange={(e) => setData("email", e.target.value)}
                                required
                                autoComplete="username"
                                placeholder="nama@email.com"
                            />
                            <InputError className="mt-2" message={errors.email} />
                        </div>
                    </div>

                    {/* Verify notice */}
                    {isUnverified && (
                        <div className="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                            <p className="mb-2">
                                Alamat email kamu belum terverifikasi.
                            </p>
                            <Link
                                href={route("verification.send")}
                                method="post"
                                as="button"
                                className="inline-flex items-center gap-2 rounded-lg bg-amber-600 px-3 py-1.5 text-white transition hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2"
                            >
                                <svg className="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M2 6l10 6 10-6v12H2V6zm10 4L2 4h20l-10 6z" />
                                </svg>
                                Kirim ulang email verifikasi
                            </Link>

                            {status === "verification-link-sent" && (
                                <div className="mt-2 text-emerald-700">
                                    Tautan verifikasi baru telah dikirim ke email kamu.
                                </div>
                            )}
                        </div>
                    )}

                    {/* Actions */}
                    <div className="mt-6 flex items-center gap-3">
                        <PrimaryButton
                            disabled={processing}
                            className="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-white hover:bg-emerald-700 focus:ring-emerald-500"
                        >
                            {processing && (
                                <svg
                                    className="h-4 w-4 animate-spin"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                >
                                    <circle
                                        className="opacity-25"
                                        cx="12"
                                        cy="12"
                                        r="10"
                                        stroke="currentColor"
                                        strokeWidth="4"
                                    />
                                    <path
                                        className="opacity-75"
                                        fill="currentColor"
                                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
                                    />
                                </svg>
                            )}
                            Simpan
                        </PrimaryButton>

                        <Transition
                            show={recentlySuccessful}
                            enter="transition-opacity duration-300"
                            enterFrom="opacity-0"
                            enterTo="opacity-100"
                            leave="transition-opacity duration-500"
                            leaveFrom="opacity-100"
                            leaveTo="opacity-0"
                        >
                            <p
                                className="inline-flex items-center gap-1 text-sm text-emerald-700"
                                role="status"
                                aria-live="polite"
                            >
                                <svg className="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M9 12.75 11.25 15l3.75-4.5 1.5 1.25L11.25 18 7.5 14.25l1.5-1.5z" />
                                </svg>
                                Tersimpan!
                            </p>
                        </Transition>
                    </div>
                </form>
            </div>
        </section>
    );
}
