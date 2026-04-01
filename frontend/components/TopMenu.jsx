import AlbanianFlagIcon from '@/icons/AlbanianFlagIcon';
import AvatarIcon from '@/icons/AvatarIcon';
import UkFlagIcon from '@/icons/UkFlagIcon';
import { useState } from 'react'
import { getAuthUser } from '@/api/user';
import { Link } from 'react-router-dom';
import customRoute from '@/utils/customRoute';
import ClickAwayListener from 'react-click-away-listener';

export default function TopMenu(){

    let { data: user, isLoading } = getAuthUser()
    const [langIsOpen, updateLangIsOpen] = useState(false)
    const [logOutIsOpen, updateLogOutIsOpen] = useState(false)

    if(isLoading) return <div>loading...</div>

    return (
        <div className="sticky top-0 z-10 flex-shrink-0 flex h-16 bg-white shadow">
            <button type="button" x-on:click="mobileMenuOpen=true" className="px-4 border-r border-gray-200 text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500 md:hidden">
                <span className="sr-only">Open sidebar</span>
                {/* <!-- Heroicon name: outline/menu-alt-2 --> */}
                <svg className="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 6h16M4 12h16M4 18h7" />
                </svg>
            </button>
            <div className="flex-1 px-4 flex justify-between">
                <div className="flex-1 flex">
                </div>
                <div className="flex items-center gap-x-4 lg:gap-x-6">
                    <ClickAwayListener onClickAway={() => updateLangIsOpen(false)}>
                        <div className="relative">
                            <button type="button" onClick={() => updateLangIsOpen(!langIsOpen)} className="py-1.5 text-gray-400 hover:text-gray-500">
                                <span className="sr-only">Change language</span>
                                <AlbanianFlagIcon className="h-6 w-7 rounded-md" />
                            </button>
                            { langIsOpen && (
                                <div className="absolute right-0 z-10 mt-2.5 w-32 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabIndex="-1">
                                    {/* <!-- Active: "bg-gray-50", Not Active: "" --> */}
                                    
                                    <a onClick={() => updateLangIsOpen(false) } className="block px-3 py-1 flex items-center text-sm hover:bg-gray-100 leading-6 text-gray-900" role="menuitem" tabIndex="-1" id="user-menu-item-0">
                                        <AlbanianFlagIcon className="mr-3 h-5 w-6 rounded-md" />
                                        Shqip
                                    </a>
                                    <a onClick={() => updateLangIsOpen(false) } className="block px-3 py-1 flex items-center text-sm hover:bg-gray-100 leading-6 text-gray-900" role="menuitem" tabIndex="-1" id="user-menu-item-1">
                                        <UkFlagIcon className="mr-3 h-5 w-6 rounded-md" />
                                        English
                                    </a>
                                </div>
                            )}
                        </div>
                    </ClickAwayListener>
                    
                    {/* <!-- Separator --> */}
                    <div className="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-900/10" aria-hidden="true"></div>
                    {/* <!-- Profile dropdown --> */}
                    <ClickAwayListener onClickAway={() => updateLogOutIsOpen(false)}>
                        <div className="relative">
                            <div>
                                <button type="button" onClick={() => updateLogOutIsOpen(!logOutIsOpen)} className="-m-1.5 flex items-center p-1.5" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                    <span className="sr-only">Open user menu</span>
                                    { user.person.photo 
                                        ? <img className="h-8 w-8 rounded-full bg-gray-50" src={`https://smart.wbu.edu.al/content/photos/${ user.person_type === 'App\\Models\\Personnel' ? 'personnel' : 'students' }/orig/${user.person.photo}`} alt="photo" />
                                        :  <AvatarIcon className= 'h-8 w-8 rounded-full text-gray-100 bg-blue-300' />
                                    } 
                                    <span className="hidden lg:flex lg:items-center">
                                                        <span className="ml-4 text-sm font-semibold leading-6 text-gray-900" aria-hidden="true">{ user.person.first_name } { user.person.last_name }</span>
                                        <svg className="ml-2 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fillRule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clipRule="evenodd" />
                                        </svg>
                                    </span>
                                </button>
                            </div>
                            { logOutIsOpen && (
                                <div className="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabIndex="-1">
                                    <Link to={ customRoute('_home') } className="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 active:bg-gray-100" role="menuitem" tabIndex="-1" id="user-menu-item-0">Your Profile</Link>
                    
                                    <Link to={ customRoute('_home') } className="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 active:bg-gray-100" role="menuitem" tabIndex="-1" id="user-menu-item-1">Settings</Link>
                    
                                    <a className="cursor-pointer block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 active:bg-gray-100" role="menuitem" tabIndex="-1" id="user-menu-item-2"
                                        onClick={ (event) => {
                                            event.preventDefault();
                                            document.getElementById('logout-form').submit();
                                            
                                        }}>
                                    { 'Log out' }
                                    </a>
                
                                    <form id="logout-form" action={ route('logout') } method="POST" className="d-none">
                                    </form>
                                </div>
                            )}
                        </div>
                    </ClickAwayListener>
                </div>
            </div>
        </div>
    )
}