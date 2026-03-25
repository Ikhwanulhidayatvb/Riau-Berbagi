import React, { useEffect, useState } from "react";
import ApplicationLogo from "@/Components/ApplicationLogo";
import { Link, usePage } from "@inertiajs/react";

export default function NavbarComponent({ children }) {
  const { auth, flash } = usePage().props;
  const [show, setShow] = useState(!!flash?.success);
  const [mobileOpen, setMobileOpen] = useState(false);

  useEffect(() => {
    setShow(!!flash?.success);
    if (flash?.success) {
      const t = setTimeout(() => setShow(false), 3500);
      return () => clearTimeout(t);
    }
  }, [flash?.success]);

  const greeting = auth?.user
    ? `Selamat datang, ${auth.user.name}`
    : "Selamat datang di Riau Berbagi";

  function NavBtn({ href, active, children }) {
    return (
      <Link
        href={href}
        className={`px-3 py-1.5 rounded-md text-sm font-medium transition-all duration-200
        ${active
            ? "bg-white/25 text-white"
            : "text-white/90 hover:bg-white/10"
          }`}
      >
        {children}
      </Link>
    );
  }

  return (
    <>
      {/* NAVBAR */}
      <nav className="sticky top-0 z-50 bg-gradient-to-r from-emerald-500 via-teal-500 to-blue-500 shadow-md">
        <div className="max-w-7xl mx-auto px-4">
          <div className="flex h-16 items-center justify-between">

            {/* LEFT */}
            <div className="flex items-center gap-2 text-white">
              <Link href={route("homepage")}>
                <ApplicationLogo className="h-9 w-auto fill-white" />
              </Link>
              <span className="font-bold text-lg tracking-wide drop-shadow">
                Riau Berbagi
              </span>
            </div>

            {/* DESKTOP MENU */}
            <div className="hidden md:flex items-center gap-2">
              <NavBtn href={route("homepage")} active={route().current("homepage")}>Beranda</NavBtn>
              <NavBtn href={route("donations")} active={route().current("donations")}>Donasi</NavBtn>
              <NavBtn href={route("contact.form")} active={route().current("contact.form")}>Hubungi Kami</NavBtn>

              {/* PROFILE */}
              <div className="dropdown dropdown-end">
                <button
                  tabIndex={0}
                  className="px-3 py-1.5 rounded-md text-sm bg-white/20 text-white hover:bg-white/30 transition"
                >
                  Profile
                </button>

                <ul
                  tabIndex={0}
                  className="menu dropdown-content bg-white rounded-lg mt-2 w-52 shadow z-50 text-gray-800"
                >
                  <li className="px-3 py-2 text-xs text-gray-500">
                    {greeting}
                  </li>

                  {auth?.user && (
                    <li>
                      <Link href={route("profile.edit")}>Settings</Link>
                    </li>
                  )}

                  {(auth?.user?.role === "admin" || auth?.user?.role === "Admin") && (
                    <li>
                      <a href={route("admin.dashboard")}>Admin</a>
                    </li>
                  )}

                  {auth?.user ? (
                    <li>
                      <Link href={route("logout")} method="post" as="button">
                        Logout
                      </Link>
                    </li>
                  ) : (
                    <>
                      <li><Link href={route("login")}>Login</Link></li>
                      <li><Link href={route("register")}>Daftar</Link></li>
                    </>
                  )}
                </ul>
              </div>
            </div>

            {/* MOBILE BUTTON */}
            <button
              className="md:hidden text-white text-2xl transition-transform duration-200"
              onClick={() => setMobileOpen(!mobileOpen)}
              style={{ transform: mobileOpen ? "rotate(90deg)" : "rotate(0deg)" }}
            >
              ☰
            </button>
          </div>
        </div>

        {/* MOBILE DROPDOWN */}
        <div
          className={`md:hidden overflow-hidden transition-all duration-300
          ${mobileOpen ? "max-h-[500px] opacity-100" : "max-h-0 opacity-0"}`}
        >
          <div className="bg-gradient-to-b from-emerald-500 to-blue-500 text-white p-4 space-y-3">

            {auth?.user && (
              <div className="bg-white/20 rounded-xl p-3 animate-slideDown">
                <p className="font-semibold">{auth.user.name}</p>
                <p className="text-xs opacity-90">
                  {auth.user.role === "admin" ? "Administrator" : "Donatur"}
                </p>
              </div>
            )}

            <Link className="block py-2 transition hover:bg-white/10 rounded" href={route("homepage")}>Beranda</Link>
            <Link className="block py-2 transition hover:bg-white/10 rounded" href={route("donations")}>Donasi</Link>
            <Link className="block py-2 transition hover:bg-white/10 rounded" href={route("contact.form")}>Hubungi Kami</Link>

            <div className="h-px bg-white/30 my-2"></div>

            {auth?.user ? (
              <>
                <Link className="block py-2 transition hover:bg-white/10 rounded" href={route("profile.edit")}>Settings</Link>

                {(auth.user?.role === "admin" || auth.user?.role === "Admin") && (
                  <a className="block py-2 transition hover:bg-white/10 rounded" href={route("admin.dashboard")}>Admin</a>
                )}

                <Link
                  href={route("logout")}
                  method="post"
                  as="button"
                  className="block py-2 text-red-200 hover:bg-red-500/20 rounded transition"
                >
                  Logout
                </Link>
              </>
            ) : (
              <>
                <Link className="block py-2 transition hover:bg-white/10 rounded" href={route("login")}>Login</Link>
                <Link className="block py-2 transition hover:bg-white/10 rounded" href={route("register")}>Daftar</Link>
              </>
            )}
          </div>
        </div>
      </nav>

      {/* TOAST */}
      {show && flash?.success && (
        <div className="fixed top-4 right-4 z-50 animate-fadeIn">
          <div className="alert alert-success shadow-lg">
            <span>{flash.success}</span>
          </div>
        </div>
      )}

      {children && <main className="min-h-[calc(100vh-4rem)]">{children}</main>}
    </>
  );
}
