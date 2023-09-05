import * as React from "react";
import * as ReactDOM from "react-dom/client";
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout';
import {
    Route,
    Routes,
    BrowserRouter,
} from "react-router-dom";

ReactDOM.createRoot(document.getElementById("app")).render(
    <>
        <React.StrictMode>
            <BrowserRouter basename="/_">
                <Routes>
                    <Route element={<AuthenticatedLayout />}>
                        <Route path='admissions' element={<div>admissions</div>} />
                        <Route path='student' element={<div>student</div>} />
                        <Route index element={<div>dashboard</div>} />
                    </Route>
                </Routes>
            </BrowserRouter>
        </React.StrictMode>
    </>
);