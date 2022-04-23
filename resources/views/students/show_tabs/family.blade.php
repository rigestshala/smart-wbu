<div class="rounded-lg overflow-hidden shadow">
  <div class="mt-2 pl-2 pb-10 bg-white">
      <div class="table-title border-b border-gray-400">
          <h4 class="font-bold mx-2 mt-3 mb-1 text-gray-800">Family</h4>
      </div>
      <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1">
          <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Father's Profession</div>
          <div class="flex-1 flex flex-col md:flex-row">
              <div class="flex-1 mx-2">
                  <div class="p-1 bg-white">
                      <input type="text" name="father_profession" id="father_profession" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Father's Profession" value="{{ $student->name }}">
                      @if($errors->has('father_profession'))
                          <small class="font-bold text-red-500">
                              {{$errors->first('father_profession')}}
                          </small>
                      @endif
                  </div>    
              </div>
          </div>
      </div>
      <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
          <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Father's Current Occupation</div>
          <div class="flex-1 flex flex-col md:flex-row">
              <div class="flex-1 mx-2">
                  <div class="p-1 bg-white">
                      <input type="text" name="father_occupation" id="father_occupation" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Father's Current Occupation" value="{{ $student->surname }}">
                      @if($errors->has('father_occupation'))
                          <small class="font-bold text-red-500">
                              {{$errors->first('father_occupation')}}
                          </small>
                      @endif
                  </div>    
              </div>
          </div>
      </div>
      <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
          <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Father's Phone</div>
          <div class="flex-1 flex flex-col md:flex-row">
              <div class="flex-1 mx-2">
                  <div class="p-1 bg-white">
                      <input type="tel" name="father_phone" id="father_phone" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Father's Phone" value="{{ $student->father_name }}">
                      @if($errors->has('father_phone'))
                          <small class="font-bold text-red-500">
                              {{$errors->first('father_phone')}}
                          </small>
                      @endif
                  </div>    
              </div>
          </div>
      </div>
      <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
          <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Mother's Profession</div>
          <div class="flex-1 flex flex-col md:flex-row">
              <div class="flex-1 mx-2">
                  <div class="p-1 bg-white">
                      <input type="text" name="mother_profession" id="mother_profession" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Mother's Profession" value="{{ $student->name }}">
                      @if($errors->has('mother_profession'))
                          <small class="font-bold text-red-500">
                              {{$errors->first('mother_profession')}}
                          </small>
                      @endif
                  </div>    
              </div>
          </div>
      </div>
      <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
          <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Mother's Current Occupation</div>
          <div class="flex-1 flex flex-col md:flex-row">
              <div class="flex-1 mx-2">
                  <div class="p-1 bg-white">
                      <input type="text" name="mother_occupation" id="mother_occupation" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Mother's Current Occupation" value="{{ $student->surname }}">
                      @if($errors->has('mother_occupation'))
                          <small class="font-bold text-red-500">
                              {{$errors->first('mother_occupation')}}
                          </small>
                      @endif
                  </div>    
              </div>
          </div>
      </div>
      <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
          <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Mother's Phone</div>
          <div class="flex-1 flex flex-col md:flex-row">
              <div class="flex-1 mx-2">
                  <div class="p-1 bg-white">
                      <input type="tel" name="mother_phone" id="mother_phone" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Mother's Phone" value="{{ $student->father_name }}">
                      @if($errors->has('mother_phone'))
                          <small class="font-bold text-red-500">
                              {{$errors->first('mother_phone')}}
                          </small>
                      @endif
                  </div>    
              </div>
          </div>
      </div>
      <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
          <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Home Phone</div>
          <div class="flex-1 flex flex-col md:flex-row">
              <div class="flex-1 mx-2">
                  <div class="p-1 bg-white">
                      <input type="tel" name="home_phone" id="home_phone" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Home Phone" value="{{ $student->father_name }}">
                      @if($errors->has('home_phone'))
                          <small class="font-bold text-red-500">
                              {{$errors->first('home_phone')}}
                          </small>
                      @endif
                  </div>    
              </div>
          </div>
      </div>
      <div class="float-right py-4 pr-3">
          <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">Save Changes</button>
      </div>
  </div>
</div>
