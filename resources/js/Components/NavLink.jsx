import { Link } from '@inertiajs/react';

export default function NavLink({ active = false, className = '', children, ...props }) {
    return (
        <Link
            {...props}
            className={
                'inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none ' +
                (active
                    ? 'border-orange-500 text-black focus:border-orange-700 '
                    : 'border-transparent text-gray-600 hover:text-black hover:border-gray-300 focus:text-black focus:border-gray-300 ') +
                className
            }
        >
            {children}
        </Link>
    );
}
