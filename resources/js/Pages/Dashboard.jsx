
import { Head, usePage } from '@inertiajs/react';
import FooterComponent from '@/Components/FooterComponent';
import NavbarComponent from '@/Components/NavbarComponent';
import HeroComponent from '@/Components/HeroComponent';

export default function Dashboard() {
    const { data } = usePage().props;
    return (
        <div className="flex flex-col min-h-screen bg-gray-100">
                   <Head title="dashboard" />
       
                   {/* Navbar */}
                   <NavbarComponent />
       
                   {/* Hero dengan spasi */}
                   <main className="flex-grow py-10 px-4 flex justify-center">
                       <HeroComponent data={data} />
                   </main>
       
                   {/* Footer */}
                   <FooterComponent />
             </div>
    );
}
