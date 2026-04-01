import { useState } from 'react';
import { NavLink } from 'react-router-dom';
import classNames from 'classnames';
import RightArrowIcon from '@/icons/RightArrowIcon';
import customRoute from '@/utils/customRoute';

export default function MenuSection({ section: { label, items, icon, route: _route } }) {

    const [isOpen, setIsOpen] = useState(false);
    const hasItems = items && items.length > 0
    const Icon = icon

    return (
        _route
            ? (
                <NavLink to={customRoute(_route)} className={({ isActive, isPending }) =>
                    classNames('px-2 py-2 text-sm font-medium rounded-lg my-1 hover:cursor-pointer group flex items-center',
                        isActive
                            ? 'text-white bg-slate-800 border border-transparent'
                            : 'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:text-white hover:cursor-pointer group flex items-center')}>
                    <Icon className="text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6" />
                    <div className="font-semibold">{label} </div>
                </NavLink>
            )
            : (
                <div className="block">
                    <div className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                        <button onClick={() => setIsOpen(!isOpen)} className="flex flex-grow items-center justify-between py-2">
                            <div className="flex items-center">
                                <Icon className="text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6" />
                                <div className="font-semibold">{label}</div>
                            </div>
                            {hasItems &&
                                <span className="bg-slate-700 rounded-md">
                                    <svg fill="currentColor" viewBox="0 0 20 20"
                                        className={classNames([
                                            'inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1',
                                            isOpen ? 'rotate-180' : 'rotate-0',
                                        ])}><path fillRule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clipRule="evenodd"></path></svg>
                                </span>}
                        </button>
                    </div>

                    {
                        hasItems && isOpen && (
                            <div>
                                <div className="">
                                    {items.map(menuItem => (
                                        <NavLink key={menuItem.label} to={customRoute(menuItem.route)}
                                            className={({ isActive, isPending }) => classNames('px-2 py-2 text-sm font-medium rounded-lg my-1 hover:cursor-pointer group flex items-center',
                                                isActive
                                                    ? 'text-white bg-slate-800 border border-transparent'
                                                    : 'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:text-white hover:cursor-pointer group flex items-center')}>
                                            <RightArrowIcon className="text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5" />
                                            {menuItem.label}
                                        </NavLink>
                                    ))}
                                </div>
                            </div>
                        )
                    }
                </div >
            )
    )
}