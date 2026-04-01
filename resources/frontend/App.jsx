import axios from 'axios'
import * as React from "react";
import * as ReactDOM from "react-dom/client";
// import AuthenticatedLayout from '@/layouts/AuthenticatedLayout';
// import { default as RegisterStudent } from '@/pages/student_affairs/student/Register/Register';
import { ToastContainer } from 'react-toastify';
// import { useSidebar } from "./hooks/sidebar/sidebar.js";

import {
    Route,
    Routes,
    BrowserRouter,
    useRoutes,
    RouterProvider,
    createBrowserRouter,
} from "react-router-dom";

import CurriculaIndex from './pages/curricula/Index';
import CurriculaShow from './pages/curricula/Show';
import SidebarContainer from './components/Sidebar/Sidebar';

window.fetcher = url => axios.get(url).then(res => res.data)

const router = createBrowserRouter([
    {
        children: [
            { index: true, element: <CurriculaIndex /> },
            { path: ':studyProgramId/:curriculumId', element: <CurriculaShow /> },
        ]
    }
], { basename: '/curr_dev' })

// const { content, isOpen, closeSidebar } = useSidebar();


ReactDOM.createRoot(document.getElementById("app")).render(
    <>
        <React.StrictMode>
            <RouterProvider router={router}/>
            {/* <SidebarContainer /> */}
            <ToastContainer />
        </React.StrictMode>
    </>
);