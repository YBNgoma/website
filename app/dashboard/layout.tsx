import Link from 'next/link'
import { ReactNode } from 'react'

export default function DashboardLayout({
    children,
}: {
    children: ReactNode
}) {
    return (
        <div className="min-h-screen bg-gray-100 flex">
            {/* Sidebar */}
            <aside className="w-64 bg-blue-900 text-white flex-shrink-0 hidden md:block">
                <div className="p-6">
                    <h1 className="text-2xl font-bold">Victory College</h1>
                    <p className="text-blue-200 text-sm mt-1">LMS Portal</p>
                </div>
                <nav className="mt-6">
                    <Link href="/dashboard" className="block py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                        Dashboard
                    </Link>
                    <Link href="/dashboard/student" className="block py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                        Student View
                    </Link>
                    <Link href="/dashboard/teacher" className="block py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                        Teacher View
                    </Link>
                    <Link href="/dashboard/messages" className="block py-2.5 px-4 rounded transition duration-200 hover:bg-blue-800">
                        Messages
                    </Link>
                    <div className="border-t border-blue-800 mt-6 pt-6 px-4">
                        <Link href="/" className="text-sm text-blue-300 hover:text-white">Exit to Website</Link>
                    </div>
                </nav>
            </aside>

            {/* Main Content */}
            <main className="flex-1 p-8">
                {children}
            </main>
        </div>
    )
}
