import { getPayload } from 'payload'
import config from '@/payload.config'
import { NextRequest, NextResponse } from 'next/server'

// Helper to shuffle an array
function shuffleArray(array: any[]) {
    const newArr = [...array]
    for (let i = newArr.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1))
            ;[newArr[i], newArr[j]] = [newArr[j], newArr[i]]
    }
    return newArr
}

export async function GET(
    req: NextRequest,
    context: { params: Promise<{ id: string }> }
) {
    const { id: quizId } = await context.params;
    const payload = await getPayload({ config })
    const { user } = await payload.auth(req)

    if (!user || user.role !== 'student') {
        return NextResponse.json({ error: 'Unauthorized' }, { status: 401 })
    }

    try {
        // Fetch the quiz
        const quiz = await payload.findByID({
            collection: 'quizzes',
            id: quizId,
            depth: 1,
        })

        if (!quiz) {
            return NextResponse.json({ error: 'Quiz not found' }, { status: 404 })
        }

        // Verify the student is in the class
        const cls = typeof quiz.class === 'object' ? quiz.class : { students: [] }
        const studentIds = (cls.students || []).map((s: any) => typeof s === 'object' ? s.id : s)

        if (!studentIds.includes(user.id)) {
            return NextResponse.json({ error: 'You are not enrolled in the class for this quiz' }, { status: 403 })
        }

        // Verify they haven't submitted yet
        const submissions = await payload.find({
            collection: 'quiz-submissions',
            where: {
                student: { equals: user.id },
                quiz: { equals: quizId },
            },
        })

        if (submissions.totalDocs > 0) {
            return NextResponse.json({ error: 'You have already submitted this quiz' }, { status: 400 })
        }

        // Process questions: Strip answers and randomize
        let processedQuestions = (quiz.questions || []).map((q: any) => {
            if (q.blockType === 'multipleChoice') {
                return {
                    ...q,
                    options: shuffleArray(
                        (q.options || []).map((opt: any) => ({
                            id: opt.id,
                            optionText: opt.optionText,
                            // Omit isCorrect
                        }))
                    ),
                }
            }
            return q
        })

        processedQuestions = shuffleArray(processedQuestions)

        return NextResponse.json({
            id: quiz.id,
            title: quiz.title,
            duration: quiz.duration,
            class: quiz.class,
            subject: quiz.subject,
            questions: processedQuestions,
        })

    } catch (error) {
        console.error('Fetch quiz error:', error)
        return NextResponse.json({ error: 'Internal server error' }, { status: 500 })
    }
}
