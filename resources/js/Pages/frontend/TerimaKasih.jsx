import { Head, Link } from '@inertiajs/react';

export default function TerimaKasih({ success, status, donatur, campaign }) {
  return (
    <section className="min-h-screen bg-gray-50">
      <div className="max-w-3xl mx-auto p-6 bg-white rounded shadow mt-10">
        {success ? (
          <>
            <h1 className="text-2xl font-bold text-green-600 mb-2">Terima kasih telah membantu saudara kita</h1>
            <p className="mb-6 text-black">Donasi kamu untuk <b>{campaign?.title}</b> berhasil diproses.</p>
          </>
        ) : (
          <>
            <h1 className="text-2xl font-bold text-amber-600 mb-2">Pembayaran belum selesai</h1>
            <p className="mb-6 text-black">Status saat ini: <b>{status ?? 'unknown'}</b>. Jika kamu menutup popup, silakan coba lagi.</p>
          </>
        )}

        <div className="flex gap-3">
          <a href={`/donasi/campaign/${campaign?.id}/detail`} className="btn btn-primary">Lihat Campaign</a>
          {!success && (
            <a href={`/create/${campaign?.id}/donasi`} className="btn">Coba Bayar Lagi</a>
          )}
        </div>
      </div>
    </section>
  );
}

