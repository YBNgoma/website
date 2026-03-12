import { GlobalConfig } from 'payload'

export const HomePage: GlobalConfig = {
    slug: 'home-page',
    label: 'Home Page Settings',
    access: {
        read: () => true, // Publicly readable for the frontend
    },
    fields: [
        {
            name: 'hero',
            type: 'group',
            fields: [
                {
                    name: 'title',
                    type: 'text',
                    required: true,
                    defaultValue: 'An Oasis of Innovation & Excellence',
                },
                {
                    name: 'subtitle',
                    type: 'textarea',
                    required: true,
                    defaultValue: 'The Victory College stands as a beacon of academic power, shaping tomorrow\'s leaders through character, discipline, and cutting-edge education.',
                },
                {
                    name: 'backgroundImage',
                    type: 'upload',
                    relationTo: 'media',
                    required: true,
                },
            ],
        },
        {
            name: 'aboutSection',
            type: 'group',
            fields: [
                {
                    name: 'heading',
                    type: 'text',
                    required: true,
                    defaultValue: 'Welcome to Excellence',
                },
                {
                    name: 'description',
                    type: 'textarea',
                    required: true,
                    defaultValue: 'The Victory College stands as a beacon of academic power and innovation in Zimbabwe\'s educational landscape. We don\'t just teach—we inspire, innovate, and ignite the potential within every student.',
                },
            ],
        },
    ],
}
