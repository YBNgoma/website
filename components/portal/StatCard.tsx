import React from 'react'

interface StatCardProps {
    title: string;
    value: string | number;
    trend?: string;
    trendStatus?: 'up' | 'down' | 'neutral';
    subtext?: string;
    icon?: string;
    actionText?: string;
}

export function StatCard({ title, value, trend, trendStatus, subtext, icon, actionText }: StatCardProps) {
    const trendColors = {
        up: 'text-green-600 bg-green-100',
        down: 'text-red-600 bg-red-100',
        neutral: 'text-slate-600 bg-slate-100',
    }

    return (
        <div className="bg-white overflow-hidden shadow rounded-xl border border-slate-100 p-5 hover:shadow-md transition-shadow">
            <div className="flex items-center">
                <div className="flex-shrink-0">
                    <div className="h-10 w-10 rounded-md bg-victory-blue/10 flex items-center justify-center text-xl">
                        {icon || '📊'}
                    </div>
                </div>
                <div className="ml-4 w-0 flex-1">
                    <dl>
                        <dt className="text-sm font-medium text-slate-500 truncate">
                            {title}
                        </dt>
                        <dd>
                            <div className="text-2xl font-bold text-slate-900">
                                {value}
                            </div>
                        </dd>
                    </dl>
                </div>
            </div>
            {(trend || subtext || actionText) && (
                <div className="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        {trend && (
                            <span className={`inline-flex items-center px-2 py-0.5 rounded text-xs font-medium mr-2 ${trendStatus ? trendColors[trendStatus] : trendColors.neutral}`}>
                                {trend}
                            </span>
                        )}
                        {subtext && <span className="text-xs text-slate-500">{subtext}</span>}
                    </div>
                    {actionText && (
                        <button className="text-sm font-medium text-victory-red hover:text-victory-red-dark">
                            {actionText} &rarr;
                        </button>
                    )}
                </div>
            )}
        </div>
    )
}
