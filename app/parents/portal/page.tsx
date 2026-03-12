import { StatCard } from '@/components/portal/StatCard'
import { ProgressChart } from '@/components/portal/ProgressChart'
import { FeedbackList, Feedback } from '@/components/portal/FeedbackList'
import config from '@/payload.config'
import { getPayload } from 'payload'

export const dynamic = 'force-dynamic'

export default async function ParentPortalDashboard() {
    const payload = await getPayload({ config })

    // In a real app, you would get the logged-in parent's ID from session.
    // For now, we fetch the first student profile available to demonstrate integration.
    const profilesRes = await payload.find({
        collection: 'student-profiles',
        limit: 1,
    })
    
    const profile = profilesRes.docs[0] as any

    if (!profile) {
        return (
             <div className="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
                <div className="px-4 py-6 sm:px-0">
                    <h2 className="text-xl font-semibold text-slate-800 mb-6">Parent Portal</h2>
                    <div className="bg-white p-6 rounded-xl shadow border border-slate-100 italic text-slate-500">
                        No student profile data found in the CMS. Please add a Student Profile in the admin panel to view this dashboard.
                    </div>
                </div>
            </div>
        )
    }

    const studentName = profile.student && typeof profile.student === 'object' ? profile.student.name : 'Student'

    // Fetch related teacher feedback
    let teacherFeedbacks: Feedback[] = []
    if (profile.student && typeof profile.student === 'object' && profile.student.id) {
        const feedbackRes = await payload.find({
            collection: 'teacher-feedback',
            where: {
                student: { equals: profile.student.id }
            },
            sort: '-date',
            limit: 5,
        })

        teacherFeedbacks = feedbackRes.docs.map(fb => {
             const fbDoc = fb as any;
             const teacherName = fbDoc.teacher && typeof fbDoc.teacher === 'object' ? fbDoc.teacher.name : 'Teacher'
             // Create a safe date string
             let dateStr = ''
             try {
                dateStr = new Date(fbDoc.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
             } catch(e) { dateStr = String(fbDoc.date) }
             
             return {
                 id: fbDoc.id,
                 subject: 'General', // Would ideally come from the subjects collection, mock for now if not available
                 teacher: teacherName,
                 comment: fbDoc.comment,
                 type: fbDoc.type as 'positive' | 'neutral' | 'warning',
                 date: dateStr
             }
        })
    }

    // Fetch test scores
    let testScores: { subject: string, mark: number }[] = []
    if (profile.student && typeof profile.student === 'object' && profile.student.id) {
         const scoresRes = await payload.find({
            collection: 'test-scores',
            where: {
                student: { equals: profile.student.id }
            },
            limit: 10,
        })
        
        testScores = scoresRes.docs.map(ts => {
            const tsDoc = ts as any
            const testTitle = tsDoc.test && typeof tsDoc.test === 'object' ? tsDoc.test.title : 'Test'
            return {
                subject: testTitle,
                mark: tsDoc.score || 0
            }
        })
    }

    // Format currency
    const formatter = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    })

    const feeDueDate = profile.feeDueDate ? new Date(profile.feeDueDate).toLocaleDateString() : 'N/A'

    return (
        <div className="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8 animate-fade-in">
            <div className="px-4 py-6 sm:px-0">
                <h2 className="text-xl font-semibold text-slate-800 mb-6">Overview for <span className="text-victory-red">{studentName}</span></h2>

                {/* Stats Grid */}
                <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 mb-8">
                    <StatCard
                        title="Attendance"
                        value={`${profile.attendance}%`}
                        trend={profile.attendance >= 95 ? "Excellent" : "Needs Improvement"}
                        trendStatus={profile.attendance >= 95 ? "up" : "down"}
                        icon="📅"
                    />
                    <StatCard
                        title="Current Term GPA"
                        value={profile.gpa.toString()}
                        trend={profile.gpa >= 3.5 ? "Excellent" : "Stable"}
                        trendStatus={profile.gpa >= 3.5 ? "up" : "neutral"}
                        icon="📊"
                    />
                    <StatCard
                        title="Fee Balance"
                        value={formatter.format(profile.feeBalance)}
                        subtext={profile.feeBalance > 0 ? `Due by ${feeDueDate}` : 'All fees paid'}
                        icon="💳"
                        actionText={profile.feeBalance > 0 ? "Pay Now" : undefined}
                    />
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    {/* Academic Progress Chart */}
                    <div className="lg:col-span-2 bg-white rounded-xl shadow p-6 border border-slate-100">
                        <h3 className="text-lg font-bold text-slate-800 mb-4 font-serif">Academic Progress (Term 1)</h3>
                        <ProgressChart scores={testScores} teacherNote={null} />
                    </div>

                    {/* Recent Feedback */}
                    <div className="bg-white rounded-xl shadow p-6 border border-slate-100">
                        <h3 className="text-lg font-bold text-slate-800 mb-4 font-serif">Recent Feedback</h3>
                        <FeedbackList feedbacks={teacherFeedbacks} />
                    </div>
                </div>
            </div>
        </div>
    )
}
