'use client'

import { useEffect, useState } from 'react'
import { useRouter } from 'next/navigation'

export default function DashboardPage() {
    const router = useRouter()
    const [loading, setLoading] = useState(true)

    useEffect(() => {
        const checkUser = async () => {
            try {
                const res = await fetch('/api/users/me')
                const data = await res.json()

                if (res.ok && data.user) {
                    if (data.user.role === 'teacher') {
                        router.push('/dashboard/teacher')
                    } else if (data.user.role === 'student') {
                        router.push('/dashboard/student')
                    } else if (data.user.role === 'admin') {
                        router.push('/admin') // Redirect to Payload admin
                    } else {
                        // Default or parent
                        router.push('/dashboard/student') // Treat parent as student view for now or generic
                    }
                } else {
                    router.push('/login')
                }
            } catch (error) {
                router.push('/login')
            } finally {
                setLoading(false)
            }
        }

        checkUser()
    }, [router])

    if (loading) {
        return (
            <div className="min-h-screen flex items-center justify-center">
                <div className="animate-spin rounded-full h-32 w-32 border-b-2 border-blue-900"></div>
            </div>
        )
    }

    return null
}
