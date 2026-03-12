import Link from 'next/link'

export default function Footer() {
    const currentYear = new Date().getFullYear()

    return (
        <footer className="bg-slate-grey-dark text-pure-white">
            {/* Main Footer Content */}
            <div className="bg-victory-red h-1 w-full" /> {/* Victory Power Accent */}

            <div className="container py-12">
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    {/* About Section */}
                    <div>
                        <div className="flex items-center space-x-3 mb-4">
                            <div className="relative w-12 h-12 flex items-center justify-center bg-white rounded-full p-1">
                                {/* Logo Asset */}
                                <img src="/images/logo.png" alt="TVC Logo" className="w-full h-full object-contain" />
                            </div>
                            <div className="font-serif font-bold text-lg tracking-wide">The Victory College</div>
                        </div>
                        <p className="text-slate-grey-light text-sm leading-relaxed">
                            Excellence Through Innovation.
                        </p>
                    </div>

                    {/* Quick Links */}
                    <div>
                        <h3 className="font-serif font-bold text-lg mb-4 border-l-4 border-victory-red pl-3">Quick Links</h3>
                        <ul className="space-y-2">
                            <li><Link href="/about" className="text-slate-grey-light hover:text-white transition-colors text-sm">About Us</Link></li>
                            <li><Link href="/academics" className="text-slate-grey-light hover:text-white transition-colors text-sm">Academics</Link></li>
                            <li><Link href="/clubs" className="text-slate-grey-light hover:text-white transition-colors text-sm">Clubs & Activities</Link></li>
                            <li><Link href="/calendar" className="text-slate-grey-light hover:text-white transition-colors text-sm">Calendar</Link></li>
                            <li><Link href="/news" className="text-slate-grey-light hover:text-white transition-colors text-sm">News & Updates</Link></li>
                        </ul>
                    </div>

                    {/* Contact Info */}
                    <div>
                        <h3 className="font-serif font-bold text-lg mb-4 border-l-4 border-victory-red pl-3">Contact Us</h3>
                        <ul className="space-y-3 text-sm text-slate-grey-light">
                            <li className="flex items-start">
                                <span className="text-victory-red mr-2 mt-1">📍</span>
                                <span>No. 19896 of 16279 Parklands, Bulawayo</span>
                            </li>
                            <li className="flex items-center">
                                <span className="text-victory-red mr-2">📧</span>
                                <a href="mailto:actvschools@gmail.com" className="hover:text-white transition-colors">
                                    actvschools@gmail.com
                                </a>
                            </li>
                            <li className="flex items-center">
                                <span className="text-victory-red mr-2">📞</span>
                                <a href="tel:+263292490355" className="hover:text-white transition-colors">
                                    +263 292 490355
                                </a>
                            </li>
                        </ul>
                    </div>

                    {/* Newsletter */}
                    <div>
                        <h3 className="font-serif font-bold text-lg mb-4 border-l-4 border-victory-red pl-3">Connect</h3>
                        <p className="text-slate-grey-light text-sm mb-4">Join our community of innovators.</p>
                        <Link href="/newsletter" className="inline-block px-6 py-2 bg-victory-red text-white font-bold text-sm tracking-wider hover:bg-white hover:text-victory-red transition-all border border-victory-red">
                            SUBSCRIBE
                        </Link>
                    </div>
                </div>
            </div>

            {/* Bottom Bar */}
            <div className="border-t border-slate-grey py-6 bg-black/20">
                <div className="container flex flex-col md:flex-row justify-between items-center text-slate-grey-light text-xs">
                    <p>© 2026 The Victory College. All rights reserved.</p>
                    <div className="flex space-x-6 mt-4 md:mt-0">
                        <Link href="/privacy" className="hover:text-white transition-colors">Privacy Policy</Link>
                        <Link href="/terms" className="hover:text-white transition-colors">Terms of Service</Link>
                    </div>
                </div>
            </div>
        </footer>
    )
}
