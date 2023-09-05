import { Link } from 'react-router-dom';
import LogoHIcon from '@/icons/LogoHIcon';
import UsersIcon from '@/icons/UsersIcon';
import HomeIcon from '@/icons/HomeIcon';
import MenuSection from './DesktopMenu/MenuSection';

export default function DesktopMenu({ }) {

    const menuSections = [
        [
            {
                route: '_home',
                label: 'Dashboard',
                icon: HomeIcon,
                roles: [],
            }
        ],
        [
            {
                label: 'Students',
                icon: UsersIcon,
                items: [
                    { route: '_admissions.index', label: 'Registrations', roles: [] },
                    { route: '_student.index', label: 'Students', roles: [] }
                ],
                roles: []
            }
        ]
    ]

    return (
        <div className="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0">
            <div className="flex-1 flex flex-col min-h-0 bg-slate-900">
                <Link to={'/'} className="flex items-center h-16 flex-shrink-0 px-4 bg-slate-800">
                    <LogoHIcon className='h-8 w-auto text-gray-50' />
                </Link>

                <div className="flex-1 flex flex-col overflow-y-auto">
                    <div className="flex-1 px-2 py-4 space-y-1">
                        {menuSections.map(roleSections => (
                            roleSections.map(section => (
                                <MenuSection section={section} key={section.label} />
                            ))
                        ))}
                    </div>
                </div>
            </div>
        </div>
    )
}