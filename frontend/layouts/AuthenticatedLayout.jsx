import { createContext, useState } from 'react';
import { Outlet } from "react-router-dom";
import DesktopMenu from "@/components/SideMenu/DesktopMenu";

export const UpdatePageTitleContext = createContext(null);

export default function AuthenticatedLayout() {

    const [pageTitle, setPageTitle] = useState(null);

    const action = false;
    return (
        <UpdatePageTitleContext.Provider value={setPageTitle}>

            <DesktopMenu />

            <div className="md:pl-64 @endif flex flex-col min-h-full">
                <div className="flex flex-col min-h-full">
                    {/* TopMenuShouldComeHere */}
                    <main className="flex-1">
                        <div className="py-5">
                            {/* <x-status></x-status> */}
                            <div className="mx-auto px-4 sm:px-6 md:px-8 mb-2">
                                <div className="flex items-center justify-between">
                                    {pageTitle && (
                                        <div className="flex-1 min-w-0">
                                            <h2 className="text-xl font-semibold leading-7 text-gray-900 sm:text-2xl sm:truncate">{pageTitle}</h2>
                                        </div>
                                    )}
                                    {action && (
                                        <div className="flex">{action}</div>
                                    )}
                                </div>
                            </div>
                            <div className="mx-auto px-4 sm:px-6 md:px-8">
                                <Outlet />
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </UpdatePageTitleContext.Provider>
    )
}