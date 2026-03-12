import { CollectionConfig } from 'payload'

export const Classes: CollectionConfig = {
    slug: 'classes',
    admin: {
        useAsTitle: 'name',
    },
    fields: [
        {
            name: 'name',
            type: 'text',
            required: true,
            label: 'Class Name (e.g., Physics 101)',
        },
        {
            name: 'classCode',
            type: 'text',
            unique: true,
            admin: {
                position: 'sidebar',
                readOnly: true,
                description: 'Students use this code to join the class',
            },
            hooks: {
                beforeChange: [
                    ({ operation, value }) => {
                        if (operation === 'create' && !value) {
                            return Math.random().toString(36).substring(2, 8).toUpperCase()
                        }
                        return value
                    },
                ],
            },
        },
        {
            name: 'description',
            type: 'textarea',
        },
        {
            name: 'teachers',
            type: 'relationship',
            relationTo: 'users',
            hasMany: true,
            filterOptions: {
                role: { equals: 'teacher' },
            },
        },
        {
            name: 'students',
            type: 'relationship',
            relationTo: 'users',
            hasMany: true,
            filterOptions: {
                role: { equals: 'student' },
            },
        },
        {
            name: 'banner',
            type: 'upload',
            relationTo: 'media',
        },
        {
            name: 'classTeacher', // Keeping for legacy/compatibility if needed, but 'teachers' is preferred now
            type: 'relationship',
            relationTo: 'users',
            label: 'Lead Teacher',
            filterOptions: {
                role: { equals: 'teacher' },
            },
            required: false,
        },
    ],
}
