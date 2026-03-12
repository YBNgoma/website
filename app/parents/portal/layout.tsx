export default function PortalLayout({ children }: { children: React.ReactNode }) {
    return (
        <div className="min-h-screen bg-slate-50 flex flex-col pt-20">
            {/* Simple Portal Header */}
            <header className="bg-white shadow">
                <div className="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                    <h1 className="text-2xl font-bold font-serif text-victory-blue">
                        TVC Parent Portal
                    </h1>
                    <div className="text-sm text-slate-500 font-medium">
                        Welcome, John Doe
                    </div>
                </div>
            </header>

            <main className="flex-grow">
                {children}
            </main>
        </div>
    )
}
