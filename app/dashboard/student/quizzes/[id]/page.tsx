'use client'

import { useState, useEffect } from 'react'
import { useParams, useRouter } from 'next/navigation'

export default function TakeQuizPage() {
    const params = useParams()
    const router = useRouter()
    const quizId = params.id as string

    const [quiz, setQuiz] = useState<any>(null)
    const [loading, setLoading] = useState(true)
    const [error, setError] = useState('')
    const [answers, setAnswers] = useState<Record<string, any>>({})
    const [timeLeft, setTimeLeft] = useState<number | null>(null)
    const [submitting, setSubmitting] = useState(false)
    const [submitted, setSubmitted] = useState(false)

    useEffect(() => {
        const fetchQuiz = async () => {
            try {
                const res = await fetch(`/api/quizzes/${quizId}/take`)
                const data = await res.json()

                if (res.ok) {
                    setQuiz(data)
                    setTimeLeft(data.duration * 60) // Convert minutes to seconds
                } else {
                    setError(data.error || 'Failed to load quiz')
                }
            } catch (err) {
                setError('An error occurred while fetching the quiz')
            } finally {
                setLoading(false)
            }
        }
        fetchQuiz()
    }, [quizId])

    useEffect(() => {
        if (timeLeft === null || submitted || submitting) return

        if (timeLeft <= 0) {
            handleAutoSubmit()
            return
        }

        const timerId = setInterval(() => {
            setTimeLeft(prev => (prev !== null && prev > 0 ? prev - 1 : 0))
        }, 1000)

        return () => clearInterval(timerId)
    }, [timeLeft, submitted, submitting])

    const handleAutoSubmit = () => {
        // Build answers array
        submitQuizData()
    }

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault()
        submitQuizData()
    }

    const submitQuizData = async () => {
        if (submitting || submitted) return
        setSubmitting(true)

        const formattedAnswers = Object.values(answers)

        try {
            const res = await fetch(`/api/quizzes/${quizId}/submit`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ answers: formattedAnswers }),
            })

            if (res.ok) {
                setSubmitted(true)
            } else {
                const data = await res.json()
                setError(data.error || 'Failed to submit quiz')
            }
        } catch (err) {
            setError('An error occurred during submission')
        } finally {
            setSubmitting(false)
        }
    }

    const handleOptionChange = (questionId: string, optionId: string) => {
        setAnswers(prev => ({
            ...prev,
            [questionId]: {
                questionId,
                type: 'multipleChoice',
                selectedOptionId: optionId,
            }
        }))
    }

    const formatTime = (seconds: number) => {
        const m = Math.floor(seconds / 60)
        const s = seconds % 60
        return `${m}:${s.toString().padStart(2, '0')}`
    }

    if (loading) return <div className="p-10 text-center">Loading Quiz...</div>
    if (error) return <div className="p-10 text-center text-red-600 font-bold">{error}</div>

    if (submitted) {
        return (
            <div className="max-w-3xl mx-auto mt-12 bg-white p-10 rounded-xl shadow-lg text-center border-t-8 border-green-500">
                <div className="text-6xl mb-6">✅</div>
                <h1 className="text-3xl font-bold text-gray-800 mb-4">Quiz Submitted Successfully!</h1>
                <p className="text-gray-600 mb-8">
                    Your answers have been recorded. If your teacher has released scores for this quiz, you will see your marks on your dashboard later.
                </p>
                <button
                    onClick={() => router.push('/dashboard/student')}
                    className="bg-blue-900 text-white px-8 py-3 rounded-lg hover:bg-blue-800 font-semibold transition"
                >
                    Return to Dashboard
                </button>
            </div>
        )
    }

    if (!quiz) return null

    return (
        <div className="max-w-4xl mx-auto pb-20">
            {/* Header Sticky Bar */}
            <div className="bg-white sticky top-0 z-10 shadow-sm border-b px-6 py-4 flex justify-between items-center mb-8">
                <div>
                    <h1 className="text-2xl font-bold text-blue-900">{quiz.title}</h1>
                    <p className="text-sm text-gray-500">
                        {typeof quiz.class === 'object' ? quiz.class.name : ''} • {typeof quiz.subject === 'object' ? quiz.subject.name : ''}
                    </p>
                </div>
                <div className={`text-xl font-mono font-bold px-4 py-2 rounded-lg ${timeLeft !== null && timeLeft < 60 ? 'bg-red-100 text-red-700 animate-pulse' : 'bg-blue-50 text-blue-800'}`}>
                    ⏱ {timeLeft !== null ? formatTime(timeLeft) : '--:--'}
                </div>
            </div>

            <form onSubmit={handleSubmit} className="px-6 space-y-8">
                {quiz.questions?.map((q: any, index: number) => (
                    <div key={q.id} className="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <div className="flex gap-4 mb-6">
                            <span className="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 text-blue-800 flex items-center justify-center font-bold">
                                {index + 1}
                            </span>
                            <h3 className="text-lg font-medium text-gray-800 pt-1">{q.question}</h3>
                        </div>

                        {q.blockType === 'multipleChoice' && (
                            <div className="space-y-3 pl-12">
                                {q.options?.map((opt: any) => (
                                    <label
                                        key={opt.id}
                                        className={`flex items-center p-4 rounded-lg border cursor-pointer transition ${answers[q.id]?.selectedOptionId === opt.id
                                                ? 'bg-blue-50 border-blue-500 ring-1 ring-blue-500'
                                                : 'hover:bg-gray-50 border-gray-200'
                                            }`}
                                    >
                                        <input
                                            type="radio"
                                            name={`question-${q.id}`}
                                            value={opt.id}
                                            checked={answers[q.id]?.selectedOptionId === opt.id}
                                            onChange={() => handleOptionChange(q.id, opt.id)}
                                            className="w-5 h-5 text-blue-600 focus:ring-blue-500"
                                            required
                                        />
                                        <span className="ml-3 text-gray-700">{opt.optionText}</span>
                                    </label>
                                ))}
                            </div>
                        )}

                        {/* Support text answers if they exist in the quiz */}
                        {q.blockType === 'textAnswer' && (
                            <div className="pl-12">
                                <textarea
                                    className="w-full border border-gray-300 rounded-lg p-3 min-h-[100px] focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Type your answer here..."
                                    value={answers[q.id]?.textAnswer || ''}
                                    onChange={(e) => setAnswers(prev => ({
                                        ...prev,
                                        [q.id]: {
                                            questionId: q.id,
                                            type: 'textAnswer',
                                            textAnswer: e.target.value
                                        }
                                    }))}
                                    required
                                />
                            </div>
                        )}
                    </div>
                ))}

                <div className="flex justify-end pt-6">
                    <button
                        type="submit"
                        disabled={submitting}
                        className="bg-green-600 text-white px-10 py-4 rounded-xl text-lg font-bold shadow hover:bg-green-700 transition disabled:opacity-50"
                    >
                        {submitting ? 'Submitting...' : 'Submit Quiz'}
                    </button>
                </div>
            </form>
        </div>
    )
}
