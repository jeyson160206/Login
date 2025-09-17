import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';

export default function Dashboard({ auth }) {
    return (
        <AuthenticatedLayout
            user={auth.user}
            header={<h2 className="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Dashboard</h2>}
        >
            <Head title="Dashboard" />

            <div className="py-10">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {/* Stats */}
                    <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        {/* Card 1 */}
                        <div className="group relative overflow-hidden rounded-2xl bg-white/80 dark:bg-gray-800/60 backdrop-blur-xl ring-1 ring-black/5 dark:ring-white/10 p-6 shadow-sm hover:shadow-md transition">
                            <div className="flex items-center justify-between">
                                <div>
                                    <p className="text-sm text-gray-600 dark:text-gray-400">Users</p>
                                    <h3 className="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">1,482</h3>
                                </div>
                                <div className="h-10 w-10 rounded-lg bg-blue-600/10 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="h-5 w-5">
                                        <path fillRule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.75 20.25a8.25 8.25 0 1 1 16.5 0 .75.75 0 0 1-.75.75H4.5a.75.75 0 0 1-.75-.75Z" clipRule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                            <div className="mt-4 text-xs text-gray-500 dark:text-gray-400">+4.2% this week</div>
                        </div>

                        {/* Card 2 */}
                        <div className="group relative overflow-hidden rounded-2xl bg-white/80 dark:bg-gray-800/60 backdrop-blur-xl ring-1 ring-black/5 dark:ring-white/10 p-6 shadow-sm hover:shadow-md transition">
                            <div className="flex items-center justify-between">
                                <div>
                                    <p className="text-sm text-gray-600 dark:text-gray-400">Revenue</p>
                                    <h3 className="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">$12,840</h3>
                                </div>
                                <div className="h-10 w-10 rounded-lg bg-emerald-600/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="h-5 w-5">
                                        <path d="M11.47 3.97a.75.75 0 0 1 1.06 0l7.5 7.5a.75.75 0 1 1-1.06 1.06L12.75 6.31V20.25a.75.75 0 0 1-1.5 0V6.31l-6.22 6.22a.75.75 0 1 1-1.06-1.06l7.5-7.5Z" />
                                    </svg>
                                </div>
                            </div>
                            <div className="mt-4 text-xs text-gray-500 dark:text-gray-400">+8.1% this month</div>
                        </div>

                        {/* Card 3 */}
                        <div className="group relative overflow-hidden rounded-2xl bg-white/80 dark:bg-gray-800/60 backdrop-blur-xl ring-1 ring-black/5 dark:ring-white/10 p-6 shadow-sm hover:shadow-md transition">
                            <div className="flex items-center justify-between">
                                <div>
                                    <p className="text-sm text-gray-600 dark:text-gray-400">Tickets</p>
                                    <h3 className="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">238</h3>
                                </div>
                                <div className="h-10 w-10 rounded-lg bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="h-5 w-5">
                                        <path fillRule="evenodd" d="M4.5 5.25A2.25 2.25 0 0 1 6.75 3h10.5A2.25 2.25 0 0 1 19.5 5.25V12a.75.75 0 0 1-.75.75h-4.5a.75.75 0 0 0-.75.75v4.5a.75.75 0 0 1-.75.75H6.75A2.25 2.25 0 0 1 4.5 16.5v-11.25Z" clipRule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                            <div className="mt-4 text-xs text-gray-500 dark:text-gray-400">-2.3% vs last week</div>
                        </div>

                        {/* Card 4 */}
                        <div className="group relative overflow-hidden rounded-2xl bg-white/80 dark:bg-gray-800/60 backdrop-blur-xl ring-1 ring-black/5 dark:ring-white/10 p-6 shadow-sm hover:shadow-md transition">
                            <div className="flex items-center justify-between">
                                <div>
                                    <p className="text-sm text-gray-600 dark:text-gray-400">Uptime</p>
                                    <h3 className="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">99.97%</h3>
                                </div>
                                <div className="h-10 w-10 rounded-lg bg-sky-600/10 text-sky-600 dark:text-sky-400 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="h-5 w-5">
                                        <path fillRule="evenodd" d="M12 1.5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0V2.25A.75.75 0 0 1 12 1.5ZM4.5 12a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 0 1.5h-4.5A.75.75 0 0 1 4.5 12Zm13.5-.75a.75.75 0 0 1 .75.75c0 4.556-3.694 8.25-8.25 8.25S2.25 16.556 2.25 12 5.944 3.75 10.5 3.75a.75.75 0 0 1 0 1.5C6.916 5.25 3.75 8.416 3.75 12s3.166 6.75 6.75 6.75S17.25 15.584 17.25 12a.75.75 0 0 1 .75-.75Z" clipRule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                            <div className="mt-4 text-xs text-gray-500 dark:text-gray-400">stable last 24h</div>
                        </div>
                    </div>

                    {/* Content sections */}
                    <div className="mt-8 grid gap-6 lg:grid-cols-2">
                        {/* Welcome */}
                        <div className="rounded-2xl bg-white/80 dark:bg-gray-800/60 backdrop-blur-xl ring-1 ring-black/5 dark:ring-white/10 p-6 shadow-sm">
                            <h3 className="text-lg font-semibold text-gray-900 dark:text-gray-100">Welcome back, {auth.user.name}</h3>
                            <p className="mt-1 text-sm text-gray-600 dark:text-gray-400">Here is what’s happening with your application today.</p>
                            <div className="mt-6 flex flex-wrap gap-3">
                                <a href={route('profile.edit')} className="inline-flex items-center rounded-lg bg-gradient-to-r from-blue-600 to-orange-500 px-4 py-2 text-sm font-medium text-white shadow hover:from-blue-500 hover:to-orange-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    Update profile
                                </a>
                                <a href={route('dashboard')} className="inline-flex items-center rounded-lg bg-white dark:bg-gray-900 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 ring-1 ring-black/10 dark:ring-white/10 hover:bg-gray-50 dark:hover:bg-gray-800">
                                    View reports
                                </a>
                            </div>
                        </div>

                        {/* Recent activity */}
                        <div className="rounded-2xl bg-white/80 dark:bg-gray-800/60 backdrop-blur-xl ring-1 ring-black/5 dark:ring-white/10 p-6 shadow-sm">
                            <h3 className="text-lg font-semibold text-gray-900 dark:text-gray-100">Recent activity</h3>
                            <ul className="mt-4 space-y-3">
                                {[
                                    { id: 1, text: 'New user registered', time: '2m ago' },
                                    { id: 2, text: 'Invoice #1842 paid', time: '1h ago' },
                                    { id: 3, text: 'Server maintenance completed', time: 'Yesterday' },
                                ].map((item) => (
                                    <li key={item.id} className="flex items-center justify-between rounded-lg bg-white/70 dark:bg-gray-900/40 px-4 py-3 ring-1 ring-black/5 dark:ring-white/10">
                                        <span className="text-sm text-gray-700 dark:text-gray-300">{item.text}</span>
                                        <span className="text-xs text-gray-500 dark:text-gray-400">{item.time}</span>
                                    </li>
                                ))}
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
