#!/bin/bash

# Read user IDs from stdin and fetch one per second
while IFS= read -r user_id; do
    echo "Fetching user with ID: $user_id"
	    
	curl "https://smart.wbu.edu.al/ajxDt.php?cis=31542&idstemp=CI-31542-850-1-1166&apprcss=lms&action=programdetailgroupedcourses&id=$user_id"\
	  -H 'accept: application/json, text/plain, */*' \
	  -H 'accept-language: en-US,en;q=0.7' \
	  -H 'cache-control: no-cache' \
	  -b 'XSRF-TOKEN=eyJpdiI6IlRtWnpUb1Fma3VLWXl4MmxtWC9sa3c9PSIsInZhbHVlIjoiYWtHb09WN3g5L3hMTElPL1ExalJMS1crMytvTXRNVVVvSjEzTVVhYmdzaE4zUkJnUzBidjJSWmlMMFVXSS9DenJmcTUyYkZWeFdoNHNTR04ySXU5NzVON1AxZkc0aCtZdVBPMzJSMkNwVmhoa09vTFNGNjJJQXh0R0kzQWdQTHQiLCJtYWMiOiI4MWU5ZThhZTMwM2JjNTcyODVmMWRlOTY5NmU3NDI2NmY1OWEyMWFjZjY4Y2MyZGM5NDY5Y2MwY2NmZWZkOTFiIiwidGFnIjoiIn0%3D; wbu_admissions_session=eyJpdiI6InFacTNjZllaQTNJV2JJL1RZSEVzSmc9PSIsInZhbHVlIjoibTZvZGkyRDZqWDlGRW9PZVNFZ2RXOGVuR0gzYlBaUW5ydHZRKzhya0poYktKblJoVHppdWRxdWYxR05nSDh2OVBZWWdYbWsybGViM2hCcEpFeS9Ob1ovcEp3YlBGQ3ppUXR6ZWdVbVhuY3VJdzYxSUR0TU01YjEwSkZKeDNUOWEiLCJtYWMiOiJhOTBlYTYxOGVjNjMxODVjMTUwMGNmMWZjMTVhYjI2ZjNkNmNhZGI5YjI0YTc0OWQzYWE5YjYwZGRjNmZlM2EzIiwidGFnIjoiIn0%3D; PHPSESSID=c6uvfo2ehkcvrieln51k4i8qm6' \
	  -H 'pragma: no-cache' \
	  -H 'priority: u=1, i' \
	  -H 'referer: https://smart.wbu.edu.al/' \
	  -H 'sec-ch-ua: "Not)A;Brand";v="8", "Chromium";v="138", "Brave";v="138"' \
	  -H 'sec-ch-ua-mobile: ?0' \
	  -H 'sec-ch-ua-platform: "macOS"' \
	  -H 'sec-fetch-dest: empty' \
	  -H 'sec-fetch-mode: cors' \
	  -H 'sec-fetch-site: same-origin' \
	  -H 'sec-gpc: 1' \
	  -H 'user-agent: Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36' \
	  -H 'x-xsrf-token: eyJpdiI6IlRtWnpUb1Fma3VLWXl4MmxtWC9sa3c9PSIsInZhbHVlIjoiYWtHb09WN3g5L3hMTElPL1ExalJMS1crMytvTXRNVVVvSjEzTVVhYmdzaE4zUkJnUzBidjJSWmlMMFVXSS9DenJmcTUyYkZWeFdoNHNTR04ySXU5NzVON1AxZkc0aCtZdVBPMzJSMkNwVmhoa09vTFNGNjJJQXh0R0kzQWdQTHQiLCJtYWMiOiI4MWU5ZThhZTMwM2JjNTcyODVmMWRlOTY5NmU3NDI2NmY1OWEyMWFjZjY4Y2MyZGM5NDY5Y2MwY2NmZWZkOTFiIiwidGFnIjoiIn0=' > curriculas/"$user_id".json

    sleep 1
done




