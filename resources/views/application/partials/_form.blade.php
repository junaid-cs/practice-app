 <div class="mb-5">
            <label for="company_name" class="block text-sm font-medium text-gray-700 mb-1.5">Company</label>
            <input type="text" id="company_name" name="company_name" value="{{old('company_name',$application->company_name ?? '')}}" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        @error('company_name')
            <div>{{ $message }}</div>
        @enderror

        <div class="mb-5">
            <label for="role" class="block text-sm font-medium text-gray-700 mb-1.5">Role</label>
            <input type="text" id="role" name="role" value="{{old('role',$application->role ?? '')}}" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
          @error('role')
            <div>{{ $message }}</div>
        @enderror

        <div class="grid grid-cols-2 gap-4 mb-5">
            <div>
                <label for="applied_at" class="block text-sm font-medium text-gray-700 mb-1.5">Applied Date</label>
                <input type="date" id="applied_at" name="applied_at" value="{{old('applied_at',$application->applied_at ?? '')}}" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
              @error('applied_at')
            <div>{{ $message }}</div>
        @enderror
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                <select id="status" name="status" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                   @foreach (['applied'=>'Applied','interview' => 'Interview', 'offer'=> 'Offer', 'rejected'=> 'Rejected']  as $key => $item)
                   <option  {{old('status',$application->status ?? 'applied') == $key ? 'selected' : ''}}  value="{{$key}}">{{$item}}</option>
                       
                   @endforeach
             
                </select>
            </div>
              @error('status')
            <div>{{ $message }}</div>
        @enderror
        </div>

        <div class="mb-5">
            <label for="salary_range" class="block text-sm font-medium text-gray-700 mb-1.5">Salary Range (optional)</label>
            <input type="text" id="salary_range" value="{{old('salary_range',$application->salary_range ?? '')}}" name="salary_range" placeholder="e.g. ₹15-20 LPA" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
          @error('salary_range')
            <div>{{ $message }}</div>
        @enderror

        <div class="mb-6">
            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1.5">Notes (optional)</label>
            <textarea id="notes" name="notes" rows="3" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('notes', $application->notes ?? '') }}</textarea>
        </div>

        @error('notes')
            <div>{{ $message }}</div>
        @enderror