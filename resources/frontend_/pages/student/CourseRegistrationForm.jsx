import CourseVersion from "./CourseVersion";
import { CourseRegistrationContext } from "./CourseRegistration";
import {useContext, useEffect} from 'react';

export default function CourseRegistrationForm({}) {

    const {courseRegistration} = useContext(CourseRegistrationContext)
    const { failed: failedCourses, available: availableCourses } = courseRegistration ?? {};

    const semesters = [0, 1]

    const availableCoursesForThisSemester = availableCourses?.filter(versions => {
        return versions.filter(v => semesters.includes(v.curricula.pivot.semester)).length > 0
    })
    return (
        <div className="flex flex-col space-y-4 text-sm">
            {failedCourses?.length > 0 && (
                <div className="bg-red-100 py-6 px-8 rounded-md border-red-200 border space-y-3">
                    <div className="font-bold">Failed Courses</div>
                    {failedCourses?.map((courseVersions, i) => (
                        <div className="space-y-4" key={i}>
                            <CourseVersion data={courseVersions}/>
                        </div>
                    ))}
                </div>
            )}
                    
            <div className="bg-blue-100 py-6 px-8 rounded-md border-sky-200 border space-y-3">
                <div className="font-bold">Available Courses</div>
                {availableCoursesForThisSemester?.map((courseVersion, i) => (
                    <div className="space-y-4" key={i}>
                        <CourseVersion data={courseVersion}/>
                    </div>
                ))}
            </div>
        </div>
    )
}