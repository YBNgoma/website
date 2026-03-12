'use client'

import { useState } from 'react'

export default function MessagesPage() {
    const [activeTab, setActiveTab] = useState('inbox')

    return (
        <div>
            <h1 className="text-3xl font-bold text-gray-800 mb-6">Messages</h1>

            <div className="flex space-x-4 mb-6">
                <button
                    onClick={() => setActiveTab('inbox')}
                    className={`px-4 py-2 rounded-md font-medium ${activeTab === 'inbox' ? 'bg-blue-900 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'}`}
                >
                    Inbox
                </button>
                <button
                    onClick={() => setActiveTab('sent')}
                    className={`px-4 py-2 rounded-md font-medium ${activeTab === 'sent' ? 'bg-blue-900 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'}`}
                >
                    Sent
                </button>
                <button
                    onClick={() => setActiveTab('compose')}
                    className={`px-4 py-2 rounded-md font-medium ${activeTab === 'compose' ? 'bg-blue-900 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'}`}
                >
                    Compose New
                </button>
            </div>

            {activeTab === 'inbox' && (
                <div className="bg-white rounded-lg shadow overflow-hidden">
                    <ul className="divide-y divide-gray-200">
                        <li className="px-6 py-4 hover:bg-gray-50 cursor-pointer">
                            <div className="flex justify-between items-center mb-1">
                                <span className="font-bold text-gray-900">Principal Skinner</span>
                                <span className="text-sm text-gray-500">Today, 10:30 AM</span>
                            </div>
                            <p className="text-sm font-medium text-gray-800">Staff Meeting Reminder</p>
                            <p className="text-sm text-gray-600 truncate">Please remember that we have a staff meeting today at 3 PM in the conference room.</p>
                        </li>
                        <li className="px-6 py-4 hover:bg-gray-50 cursor-pointer bg-blue-50/30">
                            <div className="flex justify-between items-center mb-1">
                                <span className="font-bold text-gray-900">Mrs. Krabappel</span>
                                <span className="text-sm text-gray-500">Yesterday</span>
                            </div>
                            <div className="flex items-center">
                                <span className="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                                <p className="text-sm font-medium text-gray-800">Bart's Homework</p>
                            </div>
                            <p className="text-sm text-gray-600 truncate">Bart has not turned in his homework for the third time this week.</p>
                        </li>
                    </ul>
                </div>
            )}

            {activeTab === 'compose' && (
                <div className="bg-white rounded-lg shadow p-6">
                    <form className="space-y-6">
                        <div>
                            <label htmlFor="recipient" className="block text-sm font-medium text-gray-700">Recipient</label>
                            <input type="text" id="recipient" className="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Search for user..." />
                        </div>
                        <div>
                            <label htmlFor="subject" className="block text-sm font-medium text-gray-700">Subject</label>
                            <input type="text" id="subject" className="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                        </div>
                        <div>
                            <label htmlFor="content" className="block text-sm font-medium text-gray-700">Message</label>
                            <textarea id="content" rows={6} className="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
                        </div>
                        <div className="flex justify-end">
                            <button type="button" className="bg-blue-900 text-white px-4 py-2 rounded-md hover:bg-blue-800">Send Message</button>
                        </div>
                    </form>
                </div>
            )}
        </div>
    )
}
