import ApplicationLogo from '@/Components/ApplicationLogo';
import { Link } from '@inertiajs/react';

export default function Guest({ children }) {
    return (
        <div className="min-h-screen flex flex-col items-center justify-center p-6 sm:p-8 bg-white text-black">
            
            <div className="relative">
                <Link href="/">
                    <ApplicationLogo className="w-40 sm:w-48 h-auto object-contain" />
                </Link>
            </div>

            <div className="relative w-full sm:max-w-md mt-6">
                <div className="px-6 py-6 sm:px-8 sm:py-8 bg-white shadow-lg border border-gray-200 sm:rounded-2xl">
                    {children}
                </div>
            </div>
        </div>
    );
}
