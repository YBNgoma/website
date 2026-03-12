import type { CollectionConfig } from 'payload'

export const Events: CollectionConfig = {
    slug: 'events',
    labels: {
        singular: 'Event',
        plural: 'Events',
    },
    admin: {
        useAsTitle: 'title',
        defaultColumns: ['title', 'date', 'tag', 'featured'],
    },
    access: {
        read: () => true,
    },
    fields: [
        {
            name: 'title',
            type: 'text',
            required: true,
            label: 'Event Title',
        },
        {
            name: 'date',
            type: 'date',
            required: true,
            label: 'Event Date',
        },
        {
            name: 'time',
            type: 'text',
            label: 'Event Time',
            admin: {
                description: 'e.g., "14:00 - 16:00" or "2:00 PM - 4:00 PM"',
            },
        },
        {
            name: 'location',
            type: 'text',
            required: true,
            label: 'Location',
        },
        {
            name: 'description',
            type: 'richText',
            label: 'Event Description',
        },
        {
            name: 'tag',
            type: 'select',
            required: true,
            options: [
                {
                    label: 'Robotics Meet',
                    value: 'robotics-meet',
                },
                {
                    label: 'Swimming Gala',
                    value: 'swimming-gala',
                },
                {
                    label: 'Chess Tournament',
                    value: 'chess-tournament',
                },
                {
                    label: 'Drama Performance',
                    value: 'drama-performance',
                },
                {
                    label: 'Debate Competition',
                    value: 'debate-competition',
                },
                {
                    label: 'Taekwondo Championship',
                    value: 'taekwondo-championship',
                },
                {
                    label: 'Academic',
                    value: 'academic',
                },
                {
                    label: 'School Assembly',
                    value: 'assembly',
                },
                {
                    label: 'Parent Meeting',
                    value: 'parent-meeting',
                },
                {
                    label: 'Other',
                    value: 'other',
                },
            ],
            label: 'Event Tag/Category',
        },
        {
            name: 'form_level',
            type: 'select',
            hasMany: true,
            label: 'Form Level(s)',
            options: [
                {
                    label: 'Form 1',
                    value: 'form-1',
                },
                {
                    label: 'Form 2',
                    value: 'form-2',
                },
                {
                    label: 'Form 3',
                    value: 'form-3',
                },
                {
                    label: 'All Forms',
                    value: 'all',
                },
            ],
            admin: {
                description: 'Which form levels should see this event?',
            },
        },
        {
            name: 'featured_image',
            type: 'upload',
            relationTo: 'media',
            label: 'Featured Image',
        },
        {
            name: 'featured',
            type: 'checkbox',
            defaultValue: false,
            label: 'Feature on Homepage',
        },
    ],
}
