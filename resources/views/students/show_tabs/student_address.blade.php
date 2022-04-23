<div class="rounded-lg overflow-hidden shadow">
  <div class="mt-2 pl-2 pb-10 bg-white">
      <div class="table-title border-b border-gray-400">
          <h4 class="font-bold mx-2 mt-3 mb-1 text-gray-800">Student's Current Address</h4>
      </div>
      <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1">
          <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Address</div>
          <div class="flex-1 flex flex-col md:flex-row">
              <div class="flex-1 mx-2">
                  <div class="p-1 bg-white">
                      <textarea type="text" name="student_address" id="student_address" rows="4" cols="50" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" value="{{ $student->name }}"> </textarea>
                      @if($errors->has('student_address'))
                          <small class="font-bold text-red-500">
                              {{$errors->first('student_address')}}
                          </small>
                      @endif
                  </div>    
              </div>
          </div>
      </div>
      <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
          <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">District</div>
          <div class="flex-1 flex flex-col md:flex-row">
              <div class="flex-1 mx-2">
                  <div class="p-1 bg-white">
                      <input type="text" name="student_district" id="student_district" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="District" value="{{ $student->surname }}">
                      @if($errors->has('student_district'))
                          <small class="font-bold text-red-500">
                              {{$errors->first('student_district')}}
                          </small>
                      @endif
                  </div>    
              </div>
          </div>
      </div>
      <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
          <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Municipality</div>
          <div class="flex-1 flex flex-col md:flex-row">
              <div class="flex-1 mx-2">
                  <div class="p-1 bg-white">
                      <input type="text" name="student_municipality" id="student_municipality" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Municipality" value="{{ $student->father_name }}">
                      @if($errors->has('student_municipality'))
                          <small class="font-bold text-red-500">
                              {{$errors->first('student_municipality')}}
                          </small>
                      @endif
                  </div>    
              </div>
          </div>
      </div>
      <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
          <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">City</div>
          <div class="flex-1 flex flex-col md:flex-row">
              <div class="flex-1 mx-2">
                  <div class="p-1 bg-white">
                      <input type="text" name="student_city" id="student_city" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="City" value="{{ $student->name }}">
                      @if($errors->has('student_city'))
                          <small class="font-bold text-red-500">
                              {{$errors->first('student_city')}}
                          </small>
                      @endif
                  </div>    
              </div>
          </div>
      </div>
      <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
          <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Birth Place Country</div>
          <div class="flex-1 flex flex-col md:flex-row">
              <div class="flex-1 mx-2">
                  <div class="p-1 bg-white flex">
                      <select id="student_country" name="student_country" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                          <option disabled selected value>Select birth country</option>
                          @foreach ($countries as $country )
                              <option value="{{ $country->id }}" @if ($student->country_id == $country->id) selected="selected" @endif >{{ $country->name }}</option>
                          @endforeach
                      </select>
                  </div> 
                  @if($errors->has('country'))
                      <small class="font-bold text-red-500">
                          {{$errors->first('country')}}
                      </small>
                  @endif   
              </div>
          </div>
      </div>
      <div class="float-right py-4 pr-3">
          <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">Save Changes</button>
      </div>
  </div>
</div>
