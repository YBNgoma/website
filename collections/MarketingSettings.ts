import { GlobalConfig } from 'payload'

export const MarketingSettings: GlobalConfig = {
    slug: 'marketing-settings',
    access: {
        read: () => true,
    },
    fields: [
        {
            name: 'about',
            type: 'group',
            fields: [
                {
                    name: 'mission',
                    type: 'textarea',
                },
                {
                    name: 'vision',
                    type: 'textarea',
                },
                {
                    name: 'history',
                    type: 'textarea',
                },
            ],
        },
        {
            name: 'contact',
            type: 'group',
            fields: [
                {
                    name: 'address',
                    type: 'text',
                },
                {
                    name: 'phoneMain',
                    type: 'text',
                },
                {
                    name: 'phoneAlt',
                    type: 'text',
                },
                {
                    name: 'emailMain',
                    type: 'text',
                },
                {
                    name: 'emailAdmissions',
                    type: 'text',
                },
            ],
        },
        {
            name: 'stats',
            type: 'group',
            fields: [
                {
                    name: 'passRate',
                    type: 'text',
                    defaultValue: '100%',
                },
                {
                    name: 'teacherRatio',
                    type: 'text',
                    defaultValue: '1:20',
                },
                {
                    name: 'clubsCount',
                    type: 'text',
                    defaultValue: '50+',
                },
                {
                    name: 'alumniCount',
                    type: 'text',
                    defaultValue: '1200+',
                },
            ],
        },
        {
            name: 'admissionsSteps',
            type: 'array',
            fields: [
                {
                    name: 'title',
                    type: 'text',
                },
                {
                    name: 'description',
                    type: 'textarea',
                },
            ],
        },
    ],
}
