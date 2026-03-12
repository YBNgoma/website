'use client'

import React from 'react'

export function ProgressChart({ scores, teacherNote }: { scores: { subject: string, mark: number }[], teacherNote?: string | null }) {
    const maxMark = 100

    if (!scores || scores.length === 0) {
        return <div className="text-slate-500 italic">No academic progress data available.</div>
    }

    return (
        <div className="w-full">
            <div className="flex flex-col space-y-4">
                {scores.map((score, index) => {
                    const percentage = (score.mark / maxMark) * 100
                    return (
                        <div key={score.subject} className="flex items-center">
                            <span className="w-24 text-sm font-medium text-slate-700">{score.subject}</span>
                            <div className="flex-1 ml-4 relative">
                                <div className="h-4 bg-slate-100 rounded-full overflow-hidden">
                                    <div
                                        className="h-full bg-victory-blue rounded-full transition-all duration-1000 ease-out"
                                        style={{ width: `${percentage}%` }}
                                    ></div>
                                </div>
                            </div>
                            <span className="ml-4 w-12 text-right text-sm font-bold text-slate-900">{score.mark}%</span>
                        </div>
                    )
                })}
            </div>

            {teacherNote && (
                <div className="mt-6 p-4 bg-slate-50 rounded-lg border border-slate-100">
                    <h4 className="text-sm font-semibold text-slate-800 mb-2">Teacher&apos;s Note (Term 1 Summary)</h4>
                    <p className="text-sm text-slate-600 italic">
                        &quot;{teacherNote}&quot;
                    </p>
                </div>
            )}
        </div>
    )
}
