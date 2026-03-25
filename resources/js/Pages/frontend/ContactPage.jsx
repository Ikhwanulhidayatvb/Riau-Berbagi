import NavbarComponent from "@/Components/NavbarComponent";
import { Head, useForm, usePage } from "@inertiajs/react";
import React from "react";

export default function ContactPage() {
    const { flash } = usePage().props;
    const { data, setData, post, processing, errors, reset } = useForm({
        name: "", email: "", phone: "", message: "",
    });

    function submit(e) {
        e.preventDefault();
        post(route("contact.send"), {
            onSuccess: () => reset("message"), // sisakan nama/email/phone
        });
    }

    return (
        <section className="min-h-screen bg-gray-50">
            <NavbarComponent />
            <Head title="Kontak" />
            <div className="max-w-xl mx-auto bg-white rounded shadow p-6 mt-6 mb-12">
                <h1 className="text-2xl font-bold mb-4 text-black">Kontak Kami</h1>

                {flash?.success && (
                    <div className="alert alert-success mb-4">{flash.success}</div>
                )}

                <form onSubmit={submit} className="space-y-4 text-black">
                    <div>
                        <label className="block text-sm mb-1">Nama</label>
                        <input
                            className="input input-bordered w-full bg-slate-300"
                            value={data.name}
                            onChange={e => setData("name", e.target.value)}
                            required
                        />
                        {errors.name && <p className="text-red-600 text-sm">{errors.name}</p>}
                    </div>

                    <div>
                        <label className="block text-sm mb-1">Email</label>
                        <input
                            type="email"
                            className="input input-bordered w-full bg-slate-300"
                            value={data.email}
                            onChange={e => setData("email", e.target.value)}
                            required
                        />
                        {errors.email && <p className="text-red-600 text-sm">{errors.email}</p>}
                    </div>

                    <div>
                        <label className="block text-sm mb-1">No. HP</label>
                        <input
                            className="input input-bordered w-full bg-slate-300"
                            value={data.phone}
                            onChange={e => setData("phone", e.target.value)}
                            placeholder="08xxxxxxxxxx"
                        />
                        {errors.phone && <p className="text-red-600 text-sm">{errors.phone}</p>}
                    </div>

                    <div>
                        <label className="block text-sm mb-1">Pesan</label>
                        <textarea
                            className="input input-bordered w-full bg-slate-300 min-h-[120px]"
                            value={data.message}
                            onChange={e => setData("message", e.target.value)}
                            placeholder="Tuliskan pesan kamu di sini…"
                        />
                        {errors.message && <p className="text-red-600 text-sm">{errors.message}</p>}
                    </div>

                    <div className="flex justify-end gap-2">
                        <button type="submit" className="btn btn-primary" disabled={processing}>
                            {processing ? "Mengirim…" : "Kirim"}
                        </button>
                    </div>
                </form>
            </div>
        </section>
    );
}
