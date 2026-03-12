import { getPayload } from 'payload'
import config from '@/payload.config'
import { NextRequest, NextResponse } from 'next/server'

export async function GET(req: NextRequest) {
    const payload = await getPayload({ config })
    const { user } = await payload.auth(req)

    if (!user || user.role !== 'student') {
        return NextResponse.json({ error: 'Unauthorized' }, { status: 401 })
    }

    try {
        // 1. Get classes the student is enrolled in
        const classesRes = await payload.find({
            collection: 'classes',
            where: {
                students: {
                    contains: user.id,
                },
            },
            depth: 0,
        })

        const classIds = classesRes.docs.map(c => c.id)

        if (classIds.length === 0) {
            return NextResponse.json({ homework: [], quizzes: [] })
        }

        // 2. Fetch active homework for these classes
        const now = new Date()
        const homeworkRes = await payload.find({
            collection: 'homework',
            where: {
                class: {
                    in: classIds,
                },
                dueDate: {
                    greater_than_equal: now.toISOString(),
                },
            },
            sort: 'dueDate',
            depth: 1, // To get class and subject details
        })

        // 3. Fetch quizzes for these classes (ideally ones they haven't submitted yet)
        const quizzesRes = await payload.find({
            collection: 'quizzes',
            where: {
                class: {
                    in: classIds,
                },
            },
            depth: 1,
        })

        // Also fetch submissions to filter out completed quizzes if needed
        const submissionsRes = await payload.find({
            collection: 'quiz-submissions',
            where: {
                student: {
                    equals: user.id,
                },
                quiz: {
                    in: quizzesRes.docs.map(q => q.id),
                },
            },
            depth: 0,
        })

        const submittedQuizIds = submissionsRes.docs.map(s => typeof s.quiz === 'object' ? s.quiz.id : s.quiz)

        const pendingQuizzes = quizzesRes.docs.map(quiz => ({
            ...quiz,
            submitted: submittedQuizIds.includes(quiz.id),
            // Strip questions to save bandwidth on the dashboard view
            questions: undefined,
        }))

        return NextResponse.json({
            homework: homeworkRes.docs,
            quizzes: pendingQuizzes,
        })

    } catch (error) {
        console.error('Fetch student dashboard error:', error)
        return NextResponse.json({ error: 'Internal server error' }, { status: 500 })
    }
}
