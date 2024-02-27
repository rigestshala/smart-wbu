import { getCourseRegistration } from "@/api/course-registration";
import {createContext, useState, useEffect} from 'react'
import CourseRegistrationForm from "./CourseRegistrationForm";
import CourseRegistrationConfirmation from "./CourseRegistrationConfirmation";

export const CourseRegistrationContext = createContext()

export default function CourseRegistration() {
    const currentStudySemester = 1;
    const maxEcts = 45;

    let { data: courseRegistration, isLoading } = getCourseRegistration()
    
    const selectedCoursesState = useState([]);
    const [selectedCourses, ] = selectedCoursesState;

    const totalEctsState = useState(0);
    const [totalEcts, setTotalEcts] = totalEctsState;

    const remainingEctsState = useState(0);
    const [remainingEcts, setRemainingEcts] = remainingEctsState;

    const [registrationStep, setRegistrationStep] = useState('form');

    useEffect(() => {
        const totalEcts = selectedCourses.reduce((sum, course) => sum + parseFloat(course.ects), 0)
        setTotalEcts(totalEcts)
        setRemainingEcts(maxEcts - totalEcts)
    }, [selectedCourses])

    const courseRegistrationContextValue = {
        courseRegistration,
        selectedCoursesState,
        remainingEctsState,
    }

    const submit = () => {
        setRegistrationStep('confirmation')
    }

    return (
        <CourseRegistrationContext.Provider value={courseRegistrationContextValue}>

        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="flex-1 min-w-0">
                    <h3 class="text-lg font-semibold leading-7 text-gray-900 sm:text-2xl sm:truncate">Course Registration</h3>
                </div>
                {{
                    form: (
                        <button className="px-8 py-2 bg-green-400 hover:bg-green-500 rounded-md"
                            onClick={submit}>
                            Submit
                        </button>
                    ),
                    confirmation: (
                        <div className="flex gap-3">
                            <button className="px-8 py-2 bg-yellow-400 hover:bg-yellow-500 rounded-md"
                                onClick={() => setRegistrationStep('form')}>
                                Back
                            </button>
                            <button className="px-8 py-2 bg-green-400 hover:bg-green-500 rounded-md"
                                onClick={submit}>
                                Confirm?
                            </button>
                        </div>
                    ),
                }[registrationStep]}
            </div>

            { registrationStep == 'form' && <CourseRegistrationForm />}
            { registrationStep == 'confirmation' && <CourseRegistrationConfirmation />}

            <div className="fixed bottom-2 right-2 bg-amber-200 py-3 px-4 shadow-sm rounded-md">
                ECTS: {totalEcts} / {maxEcts}
            </div>
        </div>
        </CourseRegistrationContext.Provider>
    )
}