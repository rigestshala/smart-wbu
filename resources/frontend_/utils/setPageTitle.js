import { useContext, useEffect } from 'react';
import { UpdatePageTitleContext } from '@/layouts/AuthenticatedLayout';

export default function setPageTitle(title) {
    const setPageTitle = useContext(UpdatePageTitleContext);

    useEffect(() => setPageTitle(title));
}