import { getStudentRegistrationData } from "@/api/student/register";
import { useParams } from 'react-router-dom';
import BookmarkIcon from '@/icons/BookmarkIcon';
import { useState } from 'react';
import registrationTabs from './tabs';
import SideBar from "@/components/Tabs/SideBar";
import CurrentTab from "@/components/Tabs/CurrentTab";
import { RegisterStudentContext, UpdateRegisterStudentContext } from "@/hooks/student/registration";

export default function Register() {
    const { admissionId } = useParams();
    const [loading, setLoading] = useState(false);
    // const [studentApplication, updateStudentApplication] = useState({})

    let { registrationData, isLoading } = getStudentRegistrationData(admissionId)

    if (isLoading) return 'loading...';

    // updateStudentApplication(registrationData?.student)
    const {student: studentApplication} = registrationData

    const studentFullName = `${studentApplication.first_name} ${studentApplication.last_name}`;

    return (
        <RegisterStudentContext.Provider value={studentApplication}>
            {/* <UpdateRegisterStudentContext.Provider value={updateStudentApplication}> */}
                <form method="POST" encType="multipart/form-data">
                    <div className="sm:flex sm:items-center lg:w-4/5">
                        <div className="sm:flex-auto">
                            <h1 className="text-xl font-semibold text-gray-900">Register {studentFullName}</h1>
                            <p className="mb-1.5 mt-0.5 text-sm text-gray-700">Here you can register this student. Make sure you click <strong>save</strong> button after making changes.</p>
                        </div>
                        <div className="mb-2 sm:mt-0 sm:ml-16 flex pr-8">
                            {loading
                                ? (<button type="button" className="inline-flex items-center gap-x-1.5 rounded-md bg-yellow-500 px-2 py-2 text-sm font-semibold text-white shadow-sm hover:bg-yellow-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-yellow-600">
                                    <div role="status">
                                        <svg aria-hidden="true" className="inline w-4 h-4 mr-1 text-gray-200 animate-spin dark:text-gray-600 fill-red-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor" />
                                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill" />
                                        </svg>
                                    </div>
                                    Saving ...
                                </button>)
                                : (<button type="submit" onClick={() => setLoading(true)} className="inline-flex items-center gap-x-1.5 rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                                    <BookmarkIcon className="h4 w-4" />
                                    Save All
                                </button>)
                            }
                        </div>
                    </div>
                    <div className="flex flex-col lg:flex-row">
                        <div className="flex flex-col-reverse lg:flex-row w-full gap-5">
                            <div className="table-container w-full lg:w-4/5">
                                <CurrentTab tabs={registrationTabs} />
                            </div>
                            <div className="sidebar w-full lg:w-1/5 mb-4">
                                <SideBar tabs={registrationTabs} />
                            </div>
                        </div>
                    </div>
                </form>
            {/* </UpdateRegisterStudentContext.Provider> */}
        </RegisterStudentContext.Provider>
    )
}