import { getPayload } from 'payload'
import config from '@/payload.config'
import { NextRequest, NextResponse } from 'next/server'

export async function GET(req: NextRequest) {
    const payload = await getPayload({ config })
    const { user } = await payload.auth(req)

    if (!user || user.role !== 'teacher') {
        return NextResponse.json({ error: 'Unauthorized' }, { status: 401 })
    }

    if (user.status !== 'approved') {
        return NextResponse.json({ error: 'pending_approval' }, { status: 403 })
    }

    try {
        // 1. Fetch classes taught by this teacher
        const classesRes = await payload.find({
            collection: 'classes',
            where: {
                teachers: {
                    contains: user.id,
                },
            },
            depth: 0,
        })

        const SEVEN_DAYS_MS = 7 * 24 * 60 * 60 * 1000
        const now = Date.now()

        // 2. Map over classes and check assignment recency
        const enrichedClasses = await Promise.all(
            classesRes.docs.map(async (cls) => {
                // Find most recent homework for this class
                const recentHomework = await payload.find({
                    collection: 'homework',
                    where: {
                        class: { equals: cls.id },
                    },
                    sort: '-createdAt',
                    limit: 1,
                    depth: 0,
                })

                // Find most recent quiz for this class
                const recentQuiz = await payload.find({
                    collection: 'quizzes',
                    where: {
                        class: { equals: cls.id },
                    },
                    sort: '-createdAt',
                    limit: 1,
                    depth: 0,
                })

                let lastAssignmentDate: number | null = null

                if (recentHomework.docs.length > 0) {
                    lastAssignmentDate = new Date(recentHomework.docs[0].createdAt).getTime()
                }

                if (recentQuiz.docs.length > 0) {
                    const quizDate = new Date(recentQuiz.docs[0].createdAt).getTime()
                    if (!lastAssignmentDate || quizDate > lastAssignmentDate) {
                        lastAssignmentDate = quizDate
                    }
                }

                let needsReminder = false
                if (!lastAssignmentDate || (now - lastAssignmentDate) > SEVEN_DAYS_MS) {
                    needsReminder = true
                }

                return {
                    ...cls,
                    needsReminder,
                    lastAssignmentDate: lastAssignmentDate ? new Date(lastAssignmentDate).toISOString() : null,
                }
            })
        )

        return NextResponse.json({ classes: enrichedClasses })

    } catch (error) {
        console.error('Fetch teacher dashboard error:', error)
        return NextResponse.json({ error: 'Internal server error' }, { status: 500 })
    }
}
