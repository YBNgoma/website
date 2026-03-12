'use client'

import { useEffect, useState } from 'react'

export default function StudentDashboard() {
    const [classes, setClasses] = useState<any[]>([])
    const [homework, setHomework] = useState<any[]>([])
    const [quizzes, setQuizzes] = useState<any[]>([])
    const [loading, setLoading] = useState(true)
    const [joinCode, setJoinCode] = useState('')
    const [joining, setJoining] = useState(false)
    const [message, setMessage] = useState('')

    useEffect(() => {
        fetchDashboardData()
    }, [])

    const fetchDashboardData = async () => {
        try {
            const [classesRes, dashboardRes] = await Promise.all([
                fetch('/api/classes'),
                fetch('/api/student/dashboard')
            ])

            if (classesRes.ok) {
                const data = await classesRes.json()
                setClasses(data.docs || [])
            }

            if (dashboardRes.ok) {
                const data = await dashboardRes.json()
                setHomework(data.homework || [])
                setQuizzes(data.quizzes || [])
            }
        } catch (error) {
            console.error('Error fetching dashboard data:', error)
        } finally {
            setLoading(false)
        }
    }

    const handleJoinClass = async (e: React.FormEvent) => {
        e.preventDefault()
        setJoining(true)
        setMessage('')
        try {
            const res = await fetch('/api/classes/join', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ code: joinCode }),
            })
            const data = await res.json()
            if (res.ok) {
                setMessage(`Successfully joined ${data.className}!`)
                setJoinCode('')
                fetchDashboardData() // Refresh to get classes AND new homework/quizzes
            } else {
                setMessage(data.error || 'Failed to join class')
            }
        } catch (error) {
            setMessage('An error occurred')
        } finally {
            setJoining(false)
        }
    }

    if (loading) return (
        <div className="flex justify-center items-center h-64">
            <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-900"></div>
        </div>
    )

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div className="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h1 className="text-3xl font-bold tracking-tight text-gray-900">My Dashboard</h1>
                    <p className="mt-1 text-sm text-gray-500">View your classes, assignments, and upcoming quizzes.</p>
                </div>

                <form onSubmit={handleJoinClass} className="flex gap-2 w-full md:w-auto">
                    <input
                        type="text"
                        placeholder="Class Code"
                        value={joinCode}
                        onChange={(e) => setJoinCode(e.target.value)}
                        className="px-4 py-2 border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 flex-grow md:w-48 text-gray-900 shadow-sm"
                        required
                    />
                    <button
                        type="submit"
                        disabled={joining}
                        className="bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold shadow-sm hover:bg-blue-500 transition disabled:opacity-50 flex-shrink-0"
                    >
                        {joining ? 'Joining...' : 'Join Class'}
                    </button>
                </form>
            </div>

            {message && (
                <div className={`mb-8 p-4 rounded-xl border-l-4 shadow-sm ${message.includes('Successfully') ? 'bg-green-50 border-green-500 text-green-700' : 'bg-red-50 border-red-500 text-red-700'}`}>
                    <div className="flex items-center">
                        <span className="mr-3">{message.includes('Successfully') ? '🎉' : '⚠️'}</span>
                        <p className="font-medium">{message}</p>
                    </div>
                </div>
            )}

            {classes.length === 0 ? (
                <div className="bg-white rounded-3xl shadow-sm border border-dashed border-gray-300 p-16 flex flex-col items-center justify-center text-center mt-12">
                    <div className="text-6xl mb-4 bg-gray-50 w-24 h-24 rounded-full flex items-center justify-center">🏫</div>
                    <h2 className="text-2xl font-bold text-gray-900 mb-2">No classes yet</h2>
                    <p className="text-gray-500 max-w-sm">You haven't joined any classes yet. Ask your teacher for a class code to get started!</p>
                </div>
            ) : (
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
                    {/* Active Homework */}
                    <div className="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 lg:col-span-2 flex flex-col transition-all hover:shadow-md">
                        <div className="flex items-center justify-between mb-6 border-b border-gray-100 pb-4">
                            <h2 className="text-xl font-bold text-gray-900 flex items-center gap-2">
                                <span className="p-1.5 bg-yellow-100 rounded-md text-yellow-600">📝</span>
                                Active Homework
                            </h2>
                            <span className="bg-gray-100 text-gray-600 py-1 px-3 rounded-full text-xs font-bold">{homework.length} items</span>
                        </div>

                        {homework.length === 0 ? (
                            <div className="flex-grow flex flex-col items-center justify-center py-8 text-center bg-gray-50 rounded-xl border border-dashed border-gray-200">
                                <span className="text-4xl mb-3 text-gray-300">🎉</span>
                                <p className="text-gray-500 font-medium">No homework due soon. Great job!</p>
                            </div>
                        ) : (
                            <div className="space-y-4 flex-grow">
                                {homework.map((hw) => (
                                    <div key={hw.id} className="group border border-gray-200 p-4 hover:border-yellow-400 hover:shadow-md transition-all rounded-xl flex flex-col sm:flex-row justify-between sm:items-center gap-4 bg-white relative overflow-hidden">
                                        <div className="absolute left-0 top-0 bottom-0 w-1 bg-yellow-400 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                        <div>
                                            <h3 className="font-bold text-gray-900 flex items-center gap-2 mb-1">
                                                {hw.title}
                                                <span className={`text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider font-bold ${hw.submissionType === 'digital' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700'}`}>
                                                    {hw.submissionType}
                                                </span>
                                            </h3>
                                            <p className="text-sm text-gray-500 flex items-center gap-2">
                                                <span className="font-medium text-gray-700">{typeof hw.class === 'object' ? hw.class.name : ''}</span>
                                                <span>•</span>
                                                <span className="flex items-center gap-1 text-red-500 font-medium">
                                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    Due: {new Date(hw.dueDate).toLocaleDateString()}
                                                </span>
                                            </p>
                                        </div>
                                        <button className="text-sm bg-white border border-gray-300 px-4 py-2 rounded-lg text-gray-700 font-medium hover:bg-gray-50 hover:text-blue-600 transition shadow-sm whitespace-nowrap">
                                            View Details
                                        </button>
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* Pending Quizzes */}
                    <div className="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex flex-col transition-all hover:shadow-md">
                        <div className="flex items-center justify-between mb-6 border-b border-gray-100 pb-4">
                            <h2 className="text-xl font-bold text-gray-900 flex items-center gap-2">
                                <span className="p-1.5 bg-blue-100 rounded-md text-blue-600">⏱️</span>
                                Pending Quizzes
                            </h2>
                            <span className="bg-gray-100 text-gray-600 py-1 px-3 rounded-full text-xs font-bold">{quizzes.filter(q => !q.submitted).length} items</span>
                        </div>

                        {quizzes.filter(q => !q.submitted).length === 0 ? (
                            <div className="flex-grow flex flex-col items-center justify-center py-8 text-center bg-gray-50 rounded-xl border border-dashed border-gray-200">
                                <span className="text-4xl mb-3 text-gray-300">☕</span>
                                <p className="text-gray-500 font-medium">No pending quizzes. Take a break!</p>
                            </div>
                        ) : (
                            <div className="space-y-4 flex-grow">
                                {quizzes.filter(q => !q.submitted).map(quiz => (
                                    <div key={quiz.id} className="bg-gradient-to-b from-blue-50 to-white border border-blue-100 p-4 rounded-xl shadow-sm hover:shadow-md transition">
                                        <h3 className="font-bold text-gray-900 mb-1">{quiz.title}</h3>
                                        <div className="flex items-center gap-3 text-xs text-gray-500 mb-4">
                                            <span className="bg-white px-2 py-1 rounded-md border border-gray-200 shadow-sm font-medium text-blue-700">{quiz.duration} mins</span>
                                            <span className="font-medium">{typeof quiz.class === 'object' ? quiz.class.name : ''}</span>
                                        </div>
                                        <a
                                            href={`/dashboard/student/quizzes/${quiz.id}`}
                                            className="block text-center w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-500 text-sm font-bold shadow-sm transition"
                                        >
                                            Start Quiz
                                        </a>
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                </div>
            )}

            {classes.length > 0 && (
                <>
                    <h2 className="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        Your Enrolled Classes
                    </h2>
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {classes.map((cls) => (
                            <div key={cls.id} className="group relative bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 block">
                                <div className="h-40 bg-gradient-to-br from-indigo-700 via-blue-800 to-blue-900 relative">
                                    {cls.banner && <img src={cls.banner.url} alt="" className="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-60" />}
                                    <div className="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/60 to-transparent h-20"></div>
                                </div>
                                <div className="p-6">
                                    <h3 className="text-xl font-bold text-gray-900 mb-2">{cls.name}</h3>
                                    <p className="text-gray-600 text-sm mb-6 line-clamp-2 h-10">{cls.description || 'No description provided.'}</p>

                                    <div className="pt-4 border-t border-gray-100 flex items-center justify-between">
                                        <span className="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">
                                            👨‍🏫 {cls.teachers?.length || 0} Teachers
                                        </span>
                                        <button className="text-sm font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-1 group-hover:underline">
                                            Open Class
                                            <span aria-hidden="true">→</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>
                </>
            )}
        </div>
    )
}
