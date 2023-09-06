import axios from 'axios'
import * as React from "react";
import * as ReactDOM from "react-dom/client";
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout';
import { default as RegisterStudent } from '@/pages/student_affairs/student/Register/Register';

import {
    Route,
    Routes,
    BrowserRouter,
    useRoutes,
    RouterProvider,
    createBrowserRouter,
} from "react-router-dom";
import Dashboard from './pages/Dashboard';


window.fetcher = url => axios.get(url).then(res => res.data)

const router = createBrowserRouter([
    {
        element: <AuthenticatedLayout />,
        children: [
            { index: true, element: <Dashboard /> },
            { path: 'admissions', element: (<div>admissions</div>) },
            {
                path: 'student', children: [
                    { index: true, element: (<div>student</div>) },
                    { path: ':admissionId/register', element: <RegisterStudent /> },
                ]
            }
        ]
    }
], { basename: '/_' })




ReactDOM.createRoot(document.getElementById("app")).render(
    <>
        <React.StrictMode>
            <RouterProvider router={router}>
                {/* <Routes>
                    <Route element={<AuthenticatedLayout />}>
                        <Route path='admissions' element={<div>admissions</div>} />
                        <Route path='student'>
                            <Route path=":studentId/register" element={<div>aha</div>}/>
                            <Route index element={<div>student</div>}/>
                        </Route>
                        <Route index element={<div>dashboardd</div>} />
                    </Route>
                </Routes> */}
            </RouterProvider>
        </React.StrictMode>
    </>
);