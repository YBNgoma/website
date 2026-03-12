'use client'

import { useEffect, useState } from 'react'
import Link from 'next/link'

export default function TeacherDashboard() {
    const [classes, setClasses] = useState<any[]>([])
    const [loading, setLoading] = useState(true)
    const [isPending, setIsPending] = useState(false)

    useEffect(() => {
        fetchDashboardData()
    }, [])

    const fetchDashboardData = async () => {
        try {
            const res = await fetch('/api/teacher/dashboard')
            const data = await res.json()
            if (res.ok) {
                setClasses(data.classes || [])
            } else if (res.status === 403 && data.error === 'pending_approval') {
                setIsPending(true)
            }
        } catch (error) {
            console.error('Error fetching teacher dashboard:', error)
        } finally {
            setLoading(false)
        }
    }

    if (loading) return (
        <div className="flex justify-center items-center h-64">
            <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-900"></div>
        </div>
    )

    if (isPending) {
        return (
            <div className="max-w-4xl mx-auto px-4 py-16 sm:px-6 lg:px-8 flex flex-col items-center justify-center text-center">
                <div className="text-6xl mb-6">⏳</div>
                <h2 className="text-3xl font-extrabold text-blue-900 mb-4">Account Pending Approval</h2>
                <p className="text-lg text-gray-600 mb-8 max-w-2xl">
                    Your teacher account has been registered successfully, but it is currently waiting for administrator approval. Once approved, you will have access to manage your classes and students.
                </p>
                <div className="bg-blue-50 border border-blue-100 p-6 rounded-xl flex items-start text-left max-w-md w-full">
                    <div className="flex-shrink-0 text-2xl mr-4">ℹ️</div>
                    <div>
                        <h4 className="text-blue-900 font-semibold mb-1">What happens next?</h4>
                        <p className="text-sm text-blue-800">Please contact the school office or a system administrator to fast-track your approval process.</p>
                    </div>
                </div>
            </div>
        )
    }

    const classesNeedingReminders = classes.filter(c => c.needsReminder)

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div className="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h1 className="text-3xl font-bold tracking-tight text-gray-900">Dashboard</h1>
                    <p className="mt-1 text-sm text-gray-500">Manage your classes, assignments, and students.</p>
                </div>
                <Link
                    href="/admin/collections/classes"
                    className="inline-flex items-center justify-center rounded-md bg-blue-600 px-6 py-3 font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition-all duration-200"
                >
                    <svg className="-ml-0.5 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-11.25a.75.75 0 00-1.5 0v2.5h-2.5a.75.75 0 000 1.5h2.5v2.5a.75.75 0 001.5 0v-2.5h2.5a.75.75 0 000-1.5h-2.5v-2.5z" clipRule="evenodd" />
                    </svg>
                    New Class
                </Link>
            </div>

            {/* Reminder Alert area */}
            {classesNeedingReminders.length > 0 && (
                <div className="mb-8 rounded-xl bg-orange-50 border-l-4 border-orange-400 p-6 shadow-sm">
                    <div className="flex items-start">
                        <div className="flex-shrink-0">
                            <span className="text-2xl">⚠️</span>
                        </div>
                        <div className="ml-4">
                            <h3 className="text-lg font-medium text-orange-800">Action Required: Set Assignments</h3>
                            <div className="mt-2 text-sm text-orange-700">
                                <p>It looks like some of your classes haven't had any new homework or quizzes assigned in the last 7 days. Keeping students engaged is important!</p>
                                <ul className="mt-3 list-disc space-y-1 pl-5">
                                    {classesNeedingReminders.map(c => (
                                        <li key={c.id} className="font-semibold">{c.name}</li>
                                    ))}
                                </ul>
                            </div>
                            <div className="mt-4">
                                <Link href="/admin/collections/homework" className="inline-flex items-center rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 transition">
                                    Create Homework
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <div className="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div className="p-3 bg-blue-50 rounded-lg">
                        <span className="text-blue-600 text-2xl">📚</span>
                    </div>
                    <div>
                        <p className="text-sm font-medium text-gray-500">Active Classes</p>
                        <p className="text-2xl font-bold text-gray-900">{classes.length}</p>
                    </div>
                </div>
                <div className="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
                    <div className="p-3 bg-green-50 rounded-lg">
                        <span className="text-green-600 text-2xl">👨‍🎓</span>
                    </div>
                    <div>
                        <p className="text-sm font-medium text-gray-500">Total Students</p>
                        <p className="text-2xl font-bold text-gray-900">
                            {classes.reduce((acc, cls) => acc + (cls.students?.length || 0), 0)}
                        </p>
                    </div>
                </div>
            </div>

            <h2 className="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                Your Classes
            </h2>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                {classes.length === 0 ? (
                    <div className="col-span-full bg-white rounded-3xl shadow-sm border border-dashed border-gray-300 p-16 flex flex-col items-center justify-center text-center">
                        <div className="text-6xl mb-4 bg-gray-50 w-24 h-24 rounded-full flex items-center justify-center">📭</div>
                        <h3 className="text-lg font-semibold text-gray-900 mb-1">No classes found</h3>
                        <p className="text-gray-500 max-w-sm mb-6">You aren't assigned as a teacher to any active classes right now.</p>
                        <Link href="/admin/collections/classes" className="text-blue-600 font-semibold hover:text-blue-500">
                            Get started by creating a class →
                        </Link>
                    </div>
                ) : (
                    classes.map((cls) => (
                        <div key={cls.id} className="group relative bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 block">
                            <div className="absolute top-4 right-4 z-10">
                                <span className="inline-flex items-center rounded-full bg-black/40 backdrop-blur-sm px-3 py-1 font-mono text-xs font-bold text-white shadow-sm">
                                    Code: {cls.classCode}
                                </span>
                            </div>

                            <div className="h-40 bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-900 relative">
                                {cls.banner && <img src={cls.banner.url} alt="" className="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-60" />}
                                <div className="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/60 to-transparent h-20"></div>
                                <div className="absolute bottom-4 left-6">
                                    <h3 className="text-2xl font-bold text-white tracking-tight">{cls.name}</h3>
                                </div>
                            </div>

                            <div className="p-6">
                                <p className="text-gray-600 text-sm mb-6 line-clamp-2 h-10">{cls.description || 'No description provided.'}</p>

                                <div className="pt-4 border-t border-gray-100 flex items-center justify-between">
                                    <div className="flex items-center gap-2 text-sm text-gray-500">
                                        <span>👥</span>
                                        <span className="font-medium">{cls.students?.length || 0} enrolled</span>
                                    </div>
                                    <Link href={`/admin/collections/classes/${cls.id}`} className="text-sm font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-1 group-hover:underline">
                                        Manage
                                        <span aria-hidden="true">→</span>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    ))
                )}
            </div>
        </div>
    )
}

