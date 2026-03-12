import React from 'react'

export interface Feedback {
    id: string | number;
    subject: string;
    teacher: string;
    date: string;
    comment: string;
    type: 'positive' | 'neutral' | 'warning';
}

export function FeedbackList({ feedbacks }: { feedbacks: Feedback[] }) {
    if (!feedbacks || feedbacks.length === 0) {
        return <div className="text-slate-500 italic p-4">No recent feedback available.</div>
    }

    const typeStyles = {
        positive: 'bg-green-50 border-green-200',
        neutral: 'bg-blue-50 border-blue-200',
        warning: 'bg-orange-50 border-orange-200',
    }

    return (
        <div className="space-y-4">
            {feedbacks.map((feedback) => (
                <div key={feedback.id} className={`p-4 rounded-lg border ${typeStyles[feedback.type as keyof typeof typeStyles]}`}>
                    <div className="flex justify-between items-start mb-2">
                        <div>
                            <span className="font-bold text-slate-800">{feedback.subject}</span>
                            <span className="text-sm text-slate-500 ml-2">({feedback.teacher})</span>
                        </div>
                        <span className="text-xs font-medium text-slate-500 bg-white px-2 py-1 rounded-full shadow-sm">
                            {feedback.date}
                        </span>
                    </div>
                    <p className="text-sm text-slate-700">
                        &quot;{feedback.comment}&quot;
                    </p>
                </div>
            ))}
        </div>
    )
}
