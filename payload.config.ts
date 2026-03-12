import { buildConfig } from 'payload'
import { sqliteAdapter } from '@payloadcms/db-sqlite'
import { lexicalEditor } from '@payloadcms/richtext-lexical'
import { s3Storage } from '@payloadcms/storage-s3'
import path from 'path'
import { Media } from './collections/Media'
import { Clubs } from './collections/Clubs'
import { Announcements } from './collections/Announcements'
import { Events } from './collections/Events'
import { Users } from './collections/Users'
import { HomePage } from './collections/HomePage'
import { Gallery } from './collections/Gallery'
import { Classes } from './collections/Classes'
import { Subjects } from './collections/Subjects'
import { Homework } from './collections/Homework'
import { Tests } from './collections/Tests'
import { TestScores } from './collections/TestScores'
import { Quizzes } from './collections/Quizzes'
import { QuizSubmissions } from './collections/QuizSubmissions'
import { Messages } from './collections/Messages'
import { StudentProfiles } from './collections/StudentProfiles'
import { TeacherFeedback } from './collections/TeacherFeedback'
import { Staff } from './collections/Staff'
import { Facilities } from './collections/Facilities'
import { MarketingSettings } from './collections/MarketingSettings'

export default buildConfig({
    // Configure editor
    editor: lexicalEditor(),
    secret: process.env.PAYLOAD_SECRET || 'CHANGE_ME_IN_PROD',

    // Collections
    collections: [
        Media,
        Clubs,
        Announcements,
        Events,
        Users,
        Classes,
        Subjects,
        Homework,
        Tests,
        TestScores,
        Quizzes,
        QuizSubmissions,
        Messages,
        Gallery,
        StudentProfiles,
        TeacherFeedback,
        Staff,
        Facilities,
    ],

    // Globals
    globals: [
        HomePage,
        MarketingSettings,
    ],

    // Admin panel configuration
    admin: {
        // Disable the default admin UI for now - we'll enable it after setup
        disable: false,
        meta: {
            titleSuffix: '- Victory College CMS',
            // favicon: '/favicon.ico',
        },
    },

    // Database adapter - Using SQLite for local dev, D1 for production
    db: sqliteAdapter({
        client: {
            url: process.env.DATABASE_URL || path.resolve(__dirname, './payload.db'),
        },
    }),

    // Server URL
    serverURL: process.env.NEXT_PUBLIC_SERVER_URL || 'http://localhost:3000',

    // TypeScript configuration
    typescript: {
        outputFile: path.resolve(__dirname, 'payload-types.ts'),
    },

    // Plugins - S3 storage for R2
    plugins: [
        s3Storage({
            collections: {
                media: true,
            },
            bucket: process.env.R2_BUCKET || 'victory-college-assets',
            config: {
                credentials: {
                    accessKeyId: process.env.R2_ACCESS_KEY_ID || '',
                    secretAccessKey: process.env.R2_SECRET_ACCESS_KEY || '',
                },
                region: 'auto',
                endpoint: process.env.R2_ENDPOINT || '',
                forcePathStyle: true,
            },
        }),
    ],
})
