import { CourseRegistrationContext } from "./CourseRegistration"
import {useContext} from 'react'

export default function CourseRegistrationConfirmation() {

    const {courseRegistration, selectedCoursesState} = useContext(CourseRegistrationContext)

    const [selectedCourses, ] = selectedCoursesState
    return (
        <div className="flex flex-col gap-8 mt-12">
            <div className="space-y-2">
                <h2 className="font-bold">Message</h2>
                <textarea className="w-full border border-slate-300 rounded-md" placeholder="Write a message to your advisor"></textarea>
            </div>
            <div className="space-y-2">
                <h2 className="font-bold">Selected Courses</h2>
                <table className="table table-auto w-full border-collapse border ring-1 ring-gray-300 rounded-md overflow-hidden">
                    <thead className="bg-gray-200">
                        <tr className="text-left">
                            <th className="border border-slate-300 p-3">Course Code</th>
                            <th className="border border-slate-300 p-3">Course Name</th>
                            <th className="border border-slate-300 p-3">ECTS</th>
                            <th className="border border-slate-300 p-3">Lecturer</th>
                        </tr>
                    </thead>
                    <tbody>
                        {selectedCourses.map(course => (
                            <tr key={course.id} className="even:bg-gray-100 odd:bg-white">
                                <td className="border border-slate-300 p-3">{course.code}-{course .section_order}</td>
                                <td className="border border-slate-300 p-3">
                                    <span className="font-medium underline">{course.name}</span>
                                    {course.comment && <em className="ml-2">({course.comment})</em>}
                                </td>
                                <td className="border border-slate-300 p-3">{course .ects}</td>
                                <td className="border border-slate-300 p-3">{course .lecturer.full_name_with_title}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    )
}