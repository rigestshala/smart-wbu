import axios from 'axios'
import * as React from "react";
import * as ReactDOM from "react-dom/client";
import CourseRegistration from './pages/student/CourseRegistration';


window.fetcher = url => axios.get(url).then(res => res.data)

ReactDOM.createRoot(document.getElementById("course-registration-app")).render(
    <>
        <React.StrictMode>
            <CourseRegistration />
        </React.StrictMode>
    </>
);