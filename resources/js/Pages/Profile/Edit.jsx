import { Head } from "@inertiajs/react";
import NavbarComponent from "@/Components/NavbarComponent";
import FooterComponent from "@/Components/FooterComponent";
import DeleteUserForm from "./Partials/DeleteUserForm";
import UpdatePasswordForm from "./Partials/UpdatePasswordForm";
import UpdateProfileInformationForm from "./Partials/UpdateProfileInformationForm";

export default function Edit({ mustVerifyEmail, status }) {
    return (
        <>
            <Head title="Profil" />
            <NavbarComponent />

            {/* Header sederhana */}
            <section className="bg-gradient-to-r from-emerald-50 to-white border-b">
                <div className="mx-auto max-w-7xl px-4 py-8">
                    <h1 className="text-2xl md:text-3xl font-bold text-gray-900">
                        Pengaturan Profil
                    </h1>
                    <p className="mt-1 text-sm text-gray-600">
                        Kelola informasi akun, password, dan keamanan.
                    </p>
                </div>
            </section>

            {/* Konten */}
            <main className="py-10">
                <div className="mx-auto max-w-7xl space-y-6 px-4">
                    <div className="rounded-2xl bg-white/80 backdrop-blur p-6 shadow-sm ring-1 ring-emerald-100">
                        <UpdateProfileInformationForm
                            mustVerifyEmail={mustVerifyEmail}
                            status={status}
                            className="max-w-xl"
                        />
                    </div>

                    <div className="rounded-2xl bg-white/80 backdrop-blur p-6 shadow-sm ring-1 ring-emerald-100">
                        <UpdatePasswordForm className="max-w-xl" />
                    </div>

                    <div className="rounded-2xl bg-white/80 backdrop-blur p-6 shadow-sm ring-1 ring-rose-100">
                        <DeleteUserForm className="max-w-xl" />
                    </div>
                </div>
            </main>

            <FooterComponent />
        </>
    );
}
