import { CollectionConfig } from 'payload'

export const Quizzes: CollectionConfig = {
    slug: 'quizzes',
    admin: {
        useAsTitle: 'title',
    },
    fields: [
        {
            name: 'title',
            type: 'text',
            required: true,
        },
        {
            name: 'class',
            type: 'relationship',
            relationTo: 'classes',
            required: true,
        },
        {
            name: 'subject',
            type: 'relationship',
            relationTo: 'subjects',
            required: true,
        },
        {
            name: 'duration',
            type: 'number',
            label: 'Duration (minutes)',
            required: true,
            defaultValue: 30,
        },
        {
            name: 'isScoresReleased',
            type: 'checkbox',
            label: 'Release Scores to Students',
            defaultValue: false,
            admin: {
                description: 'Check this when you are ready for students to see their marks.',
            },
        },
        {
            name: 'questions',
            type: 'blocks',
            minRows: 1,
            blocks: [
                {
                    slug: 'multipleChoice',
                    fields: [
                        {
                            name: 'question',
                            type: 'text',
                            required: true,
                        },
                        {
                            name: 'options',
                            type: 'array',
                            minRows: 2,
                            fields: [
                                {
                                    name: 'optionText',
                                    type: 'text',
                                    required: true,
                                },
                                {
                                    name: 'isCorrect',
                                    type: 'checkbox',
                                    defaultValue: false,
                                },
                            ],
                        },
                    ],
                },
                {
                    slug: 'textAnswer',
                    fields: [
                        {
                            name: 'question',
                            type: 'text',
                            required: true,
                        },
                        // Teacher needs to grade manually or simple keyword match
                        // For now, let's keep it simple.
                    ],
                },
            ],
        },
    ],
}
