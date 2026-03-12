import { getPayload } from 'payload'
import config from '@/payload.config'
import { NextRequest, NextResponse } from 'next/server'

export async function POST(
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
        const { answers } = await req.json() // Format: [ { questionId: '...', type: 'multipleChoice', selectedOptionId: '...', textAnswer: '...' } ]

        // 1. Fetch original quiz with answers
        const quiz = await payload.findByID({
            collection: 'quizzes',
            id: quizId,
            depth: 0,
        })

        if (!quiz) {
            return NextResponse.json({ error: 'Quiz not found' }, { status: 404 })
        }

        // 2. Check for existing submission
        const existing = await payload.find({
            collection: 'quiz-submissions',
            where: {
                student: { equals: user.id },
                quiz: { equals: quizId },
            },
        })

        if (existing.totalDocs > 0) {
            return NextResponse.json({ error: 'Already submitted' }, { status: 400 })
        }

        // 3. Auto-grade multiple choice questions
        let score = 0
        let totalAutoGradable = 0

        const answersData: any[] = []

        for (const submittedAnswer of answers) {
            const originalQuestion = quiz.questions?.find((q: any) => q.id === submittedAnswer.questionId)

            if (!originalQuestion) continue

            let isCorrect = false
            let pointsAwarded = 0

            if (originalQuestion.blockType === 'multipleChoice') {
                totalAutoGradable++
                const correctOption = originalQuestion.options?.find((opt: any) => opt.isCorrect)
                isCorrect = correctOption?.id === submittedAnswer.selectedOptionId
                if (isCorrect) {
                    score++
                    pointsAwarded = 1
                }

                answersData.push({
                    questionId: originalQuestion.id,
                    questionText: originalQuestion.question,
                    isCorrect,
                    pointsAwarded,
                    selectedOptionText: originalQuestion.options?.find((opt: any) => opt.id === submittedAnswer.selectedOptionId)?.optionText || '',
                })
            } else if (originalQuestion.blockType === 'textAnswer') {
                // Requires manual grading
                answersData.push({
                    questionId: originalQuestion.id,
                    questionText: originalQuestion.question,
                    isCorrect: false, // Default to false until teacher grades
                    pointsAwarded: 0,
                    textAnswer: submittedAnswer.textAnswer,
                })
            }
        }

        // Calculate percentage (based only on auto-gradable for now)
        const finalScore = totalAutoGradable > 0 ? (score / totalAutoGradable) * 100 : 0

        // 4. Save submission
        const submission = await payload.create({
            collection: 'quiz-submissions',
            data: {
                quiz: quizId,
                student: user.id,
                score: finalScore,
                answers: answersData,
            },
        })

        return NextResponse.json({ message: 'Quiz submitted successfully', submissionId: submission.id })

    } catch (error) {
        console.error('Quiz submission error:', error)
        return NextResponse.json({ error: 'Internal server error' }, { status: 500 })
    }
}
