import { CollectionConfig } from 'payload'

export const Users: CollectionConfig = {
    slug: 'users',
    auth: true,
    admin: {
        useAsTitle: 'email',
    },
    fields: [
        {
            name: 'role',
            type: 'select',
            required: true,
            defaultValue: 'student',
            options: [
                { label: 'Admin', value: 'admin' },
                { label: 'Teacher', value: 'teacher' },
                { label: 'Student', value: 'student' },
                { label: 'Parent', value: 'parent' },
            ],
        },
        {
            name: 'name',
            type: 'text',
            required: true,
        },
        {
            name: 'status',
            type: 'select',
            options: [
                { label: 'Pending', value: 'pending' },
                { label: 'Approved', value: 'approved' },
                { label: 'Rejected', value: 'rejected' },
            ],
            defaultValue: 'approved',
            required: true,
            admin: {
                description: 'Used to control access. New teachers default to pending.',
            }
        },
        // For Students
        {
            name: 'studentClass',
            type: 'relationship',
            relationTo: 'classes',
            required: false,
            admin: {
                condition: (data) => data.role === 'student',
            },
        },
        // For Teachers
        {
            name: 'subjects',
            type: 'relationship',
            relationTo: 'subjects',
            hasMany: true,
            required: false,
            admin: {
                condition: (data) => data.role === 'teacher',
            },
        },
        // For Parents
        {
            name: 'children',
            type: 'relationship',
            relationTo: 'users',
            hasMany: true,
            required: false,
            filterOptions: {
                role: { equals: 'student' },
            },
            admin: {
                condition: (data) => data.role === 'parent',
            },
        },
    ],
}
